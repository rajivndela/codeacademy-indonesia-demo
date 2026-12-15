<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Project;
use Illuminate\Database\Seeder;

class CurriculumProjectsSeeder extends Seeder
{
    public function run(): void
    {
        Assignment::query()
            ->with('course.category')
            ->where('title', 'like', 'Proyek Akhir:%')
            ->each(function (Assignment $assignment): void {
                $course = $assignment->course;
                if (! $course) {
                    return;
                }

                Project::withTrashed()->firstOrCreate(
                    [
                        'course_id' => $course->id,
                        'title' => $assignment->title,
                    ],
                    [
                        'created_by' => $assignment->created_by,
                        'objective' => "Menerapkan kompetensi {$course->category->name} pada {$course->title} melalui hasil yang dapat diperiksa.",
                        'description' => $assignment->description,
                        'requirements' => implode("\n", [
                            'Hasil proyek harus menerapkan kompetensi yang dipelajari dan dapat diperiksa oleh instruktur.',
                            'Sertakan kode atau artefak utama beserta instruksi untuk menjalankan atau meninjaunya.',
                            'Jelaskan keputusan implementasi, batasan, dan asumsi yang digunakan.',
                            'Berikan bukti pengujian atau langkah reproduksi hasil.',
                        ]),
                        'instructions' => implode("\n", [
                            '1. Pahami tujuan dan rubrik proyek; tentukan ruang lingkup yang dapat diselesaikan.',
                            '2. Rancang solusi dengan memperhatikan kebutuhan, pengguna, dan batasan.',
                            '3. Bangun proyek menggunakan teknologi kursus dan kerjakan dalam perubahan kecil.',
                            '4. Uji hasil, perbaiki masalah yang ditemukan, lalu dokumentasikan cara menjalankannya.',
                            '5. Kumpulkan catatan, tautan demo atau repository, dan lampiran yang relevan.',
                        ]),
                        'tools' => $course->category->name,
                        'rubric' => implode("\n", [
                            'Ketepatan solusi dan pemenuhan tujuan: 30 poin.',
                            'Penerapan konsep kursus: 25 poin.',
                            'Pengujian dan bukti yang dapat diulang: 20 poin.',
                            'Kualitas implementasi, aksesibilitas, atau keamanan: 15 poin.',
                            'Dokumentasi dan kejelasan pengumpulan: 10 poin.',
                        ]),
                        'due_at' => $assignment->due_at,
                        'max_score' => $assignment->max_score,
                        'status' => $course->status === 'published' ? 'published' : 'draft',
                    ],
                );
            });
    }
}
