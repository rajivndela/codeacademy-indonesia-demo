<?php

namespace App\Services;

use App\Models\CodeClueUsage;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CodeClueService
{
    private const CLUES_PER_CONTEXT = 3;

    public function quota(User $user): array
    {
        $limit = $this->limitFor($user);
        $used = (int) CodeClueUsage::query()
            ->where('user_id', $user->id)
            ->where('usage_month', now()->startOfMonth()->toDateString())
            ->value('clues_used');

        return [
            'limit' => $limit,
            'used' => $used,
            'remaining' => $limit === null ? null : max(0, $limit - $used),
        ];
    }

    public function requestClue(User $user, array $data): array
    {
        $limit = $this->limitFor($user);
        $month = now()->startOfMonth()->toDateString();
        $contextHash = hash('sha256', implode("\0", [
            $data['language'],
            $data['code'],
            $data['diagnostic'] ?? '',
            (string) ($data['line'] ?? ''),
        ]));

        return DB::transaction(function () use ($user, $data, $limit, $month, $contextHash): array {
            CodeClueUsage::query()->upsert([
                [
                    'user_id' => $user->id,
                    'usage_month' => $month,
                    'clues_used' => 0,
                    'context_clues_used' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ], ['user_id', 'usage_month'], ['updated_at']);

            $usage = CodeClueUsage::query()
                ->where('user_id', $user->id)
                ->where('usage_month', $month)
                ->lockForUpdate()
                ->firstOrFail();

            if ($limit !== null && $usage->clues_used >= $limit) {
                return $this->quotaResponse($usage, $limit) + [
                    'status' => 'quota_exceeded',
                    'allowed' => false,
                ];
            }

            $usage->context_clues_used = $usage->context_hash === $contextHash
                ? $usage->context_clues_used + 1
                : 1;
            $usage->context_hash = $contextHash;

            if ($usage->context_clues_used > self::CLUES_PER_CONTEXT) {
                return $this->quotaResponse($usage, $limit) + [
                    'status' => 'context_exhausted',
                    'allowed' => false,
                    'context_limit' => self::CLUES_PER_CONTEXT,
                    'context_clues_used' => self::CLUES_PER_CONTEXT,
                ];
            }

            $usage->clues_used++;
            $usage->save();

            return $this->quotaResponse($usage, $limit) + [
                'status' => 'success',
                'allowed' => true,
                'context_limit' => self::CLUES_PER_CONTEXT,
                'context_clues_used' => $usage->context_clues_used,
                ...$this->buildClue($data, $usage->context_clues_used),
            ];
        }, 3);
    }

    private function limitFor(User $user): ?int
    {
        $now = now();
        $activePlans = DB::table('subscriptions')
            ->join('plans', 'plans.id', '=', 'subscriptions.plan_id')
            ->where('subscriptions.user_id', $user->id)
            ->where('subscriptions.status', 'active')
            ->where(function ($query) use ($now) {
                $query->whereNull('subscriptions.starts_at')
                    ->orWhere('subscriptions.starts_at', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('subscriptions.ends_at')
                    ->orWhere('subscriptions.ends_at', '>=', $now);
            });

        if ((clone $activePlans)->where('plans.billing_cycle', 'yearly')->exists()) {
            return null;
        }

        if ((clone $activePlans)->where('plans.billing_cycle', 'monthly')->exists()) {
            return 50;
        }

        return 3;
    }

    private function quotaResponse(CodeClueUsage $usage, ?int $limit): array
    {
        return [
            'limit' => $limit,
            'used' => $usage->clues_used,
            'remaining' => $limit === null ? null : max(0, $limit - $usage->clues_used),
        ];
    }

    /**
     * @return array{title: string, clue: string}
     */
    private function buildClue(array $data, int $step): array
    {
        $diagnostic = trim($data['diagnostic'] ?? '');
        $language = $data['language'];
        $line = $data['line'] ?? $this->lineFromDiagnostic($diagnostic);
        $lineText = $line ? " pada baris {$line}" : '';
        $message = mb_substr($diagnostic, 0, 400);
        $normalized = mb_strtolower($diagnostic);

        if ($diagnostic === '') {
            $title = 'Mulai dari hasil yang bisa diamati';
            $clues = [
                'Jalankan kode dan catat pesan error pertama, termasuk nomor baris. Jika tidak ada error, tentukan output atau perilaku yang kamu harapkan tetapi belum muncul.',
                'Periksa nilai input dan hasil tiap langkah memakai console atau output kecil. Pastikan ejaan nama variabel dan bentuk datanya sesuai.',
                'Sederhanakan kode menjadi contoh terkecil yang masih menunjukkan masalah, lalu tambahkan kembali satu bagian setiap kali.',
            ];
        } elseif ($language === 'css') {
            $title = 'Periksa aturan CSS';
            $clues = [
                "Periksa selector dan nama properti{$lineText}. Pastikan selector benar-benar cocok dengan elemen yang ingin diubah.",
                'Cocokkan setiap kurung kurawal { dan }. Di dalam deklarasi, pastikan nama properti dipisahkan dari nilai dengan titik dua.',
                'Ubah satu aturan, jalankan ulang preview, lalu periksa nilai yang menang di DevTools sebelum mengubah aturan lain.',
            ];
        } elseif ($language === 'html') {
            $title = 'Periksa struktur HTML';
            $clues = [
                "Periksa tag yang disebut atau berada dekat pesan error{$lineText}; pastikan nama tag ditulis dengan benar.",
                'Cocokkan tag pembuka dan penutup serta pastikan elemen bersarang ditutup dalam urutan terbalik.',
                'Hapus bagian markup setelah baris yang bermasalah sementara, lalu tambahkan kembali elemen satu per satu.',
            ];
        } elseif (preg_match('/undefined variable|undefined name|not defined|referenceerror|nameerror|unknown identifier/i', $normalized)) {
            $title = 'Periksa nama dan cakupan variabel';
            $clues = [
                "Pesan mengarah ke nama yang tidak dikenali{$lineText}. Periksa ejaan dan huruf besar-kecil pada nama itu.",
                'Pastikan variabel atau fungsi sudah didefinisikan sebelum digunakan dan masih berada dalam cakupan (scope) yang benar.',
                $language === 'php'
                    ? 'Di PHP, periksa tanda $ pada variabel dan pastikan nama variabel konsisten.'
                    : ($language === 'python'
                        ? 'Di Python, periksa indentasi dan pastikan nama lokal tidak dipakai sebelum diberi nilai.'
                        : 'Tambahkan deklarasi yang hilang atau gunakan nama yang sama dengan deklarasi yang sudah ada.'),
            ];
        } elseif (preg_match('/typeerror|type error|cannot read|cannot access|unsupported operand|not subscriptable/i', $normalized)) {
            $title = 'Periksa tipe dan nilai sebelum dipakai';
            $clues = [
                "Operasi{$lineText} menerima nilai yang bentuknya tidak sesuai. Periksa nilai aktual tepat sebelum operasi itu.",
                'Pastikan nilai bukan null/kosong dan tipe datanya mendukung operasi yang dipanggil.',
                'Tambahkan validasi kondisi sebelum operasi, lalu jalankan lagi dengan input normal dan input kosong.',
            ];
        } elseif (preg_match('/syntax|parse error|unexpected|expected|unterminated|indentationerror|taberror/i', $normalized)) {
            $title = 'Periksa sintaks kode';
            $clues = [
                "Pesan parser: {$message}. Mulai periksa di sekitar lokasi error{$lineText}; penyebabnya dapat berada tepat sebelum token yang ditunjuk.",
                $language === 'python'
                    ? 'Periksa konsistensi indentasi, tanda titik dua setelah if/for/def, dan pasangan tanda kutip.'
                    : 'Cocokkan pasangan (), {}, [], tanda kutip, dan pemisah seperti titik koma di sekitar baris tersebut.',
                'Perbaiki satu masalah sintaks, jalankan ulang, lalu ikuti pesan terbaru. Hindari mengubah banyak baris sekaligus.',
            ];
        } else {
            $title = 'Telusuri pesan error';
            $clues = [
                "Baca pesan error pertama: {$message}. Catat lokasi barisnya{$lineText} dan cari bagian kode yang disebut.",
                'Periksa nilai yang masuk ke baris tersebut dan bandingkan dengan tipe atau format yang diharapkan.',
                'Uji bagian kecil di sekitar error dengan input yang sama. Setelah penyebab ditemukan, ubah satu hal dan jalankan ulang.',
            ];
        }

        return [
            'title' => $title,
            'clue' => $clues[$step - 1] ?? $clues[array_key_last($clues)],
        ];
    }

    private function lineFromDiagnostic(string $diagnostic): ?int
    {
        if (preg_match('/(?:line|on line)\s*(\d+)/i', $diagnostic, $matches)) {
            return (int) $matches[1];
        }

        return null;
    }
}
