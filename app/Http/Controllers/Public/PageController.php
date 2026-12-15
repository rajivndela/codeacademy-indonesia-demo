<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Plan;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('public.pages.about');
    }

    public function categories(): View
    {
        return view('public.pages.categories', [
            'categories' => Category::query()
                ->where('is_active', true)
                ->withCount(['courses' => fn ($query) => $query->where('status', 'published')])
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function contact(): View
    {
        return view('public.pages.contact', ['contact' => config('contact')]);
    }

    public function faq(): View
    {
        return view('public.pages.faq', [
            'questions' => [
                ['Apakah tersedia kursus gratis?', 'Kursus berlabel Gratis dapat diikuti setelah mendaftar dan masuk sebagai siswa.'],
                ['Bagaimana cara mendapat sertifikat?', 'Selesaikan persyaratan kursus, termasuk pelajaran dan ujian yang ditentukan, lalu ajukan sertifikat dari dashboard.'],
                ['Apakah progres belajar tersimpan?', 'Progres pelajaran, latihan, video, dan aktivitas kursus disimpan pada akun siswa.'],
                ['Bahasa apa yang dapat dijalankan di editor?', 'HTML, CSS, dan JavaScript berjalan pada preview terisolasi. PHP dan Python memerlukan Docker runner yang tersedia di server.'],
                ['Bagaimana cara berlangganan Premium?', 'Pilih paket Premium pada halaman Harga. Transaksi baru aktif setelah pembayaran diverifikasi melalui penyedia pembayaran resmi.'],
                ['Bagaimana cara menghubungi CodeAcademy Indonesia?', 'Gunakan nomor telepon atau akun Instagram dan Facebook yang tercantum pada halaman Kontak.'],
            ],
        ]);
    }

    public function pricing(): View
    {
        return view('public.pages.pricing', [
            'plans' => Plan::query()->where('is_active', true)->orderBy('price')->get(),
        ]);
    }

    public function privacy(): View
    {
        return view('public.pages.privacy');
    }

    public function terms(): View
    {
        return view('public.pages.terms');
    }
}
