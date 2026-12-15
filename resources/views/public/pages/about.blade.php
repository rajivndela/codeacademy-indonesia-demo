<x-public-page-layout
    title="Tentang Kami"
    description="Kenali tujuan CodeAcademy Indonesia dalam membantu siapa pun belajar pemrograman secara terarah."
>
    <div class="row g-4 align-items-stretch">
        <div class="col-lg-7">
            <article class="feature-card h-100 p-4 p-lg-5">
                <span class="section-eyebrow">Misi kami</span>
                <h2 class="h3 text-light mt-2">Belajar teknologi melalui praktik yang terarah.</h2>
                <p class="text-secondary">
                    CodeAcademy Indonesia adalah platform belajar pemrograman berbahasa Indonesia. Kami menyusun perjalanan belajar dari konsep dasar, latihan, kuis, hingga proyek agar siswa dapat membangun pemahaman dan portofolio secara bertahap.
                </p>
                <p class="text-secondary mb-0">
                    Setiap siswa dapat mengikuti progresnya, memperoleh umpan balik, dan melanjutkan materi sesuai kursus yang diikuti. Konten serta fitur yang tersedia ditampilkan berdasarkan status publikasi dan akses akun.
                </p>
            </article>
        </div>
        <div class="col-lg-5">
            <article class="feature-card h-100 p-4">
                <span class="section-eyebrow">Cara belajar</span>
                <ul class="list-unstyled text-secondary mt-3 mb-0">
                    <li class="mb-3"><strong class="text-light d-block">Pahami konsep</strong>Materi disusun dalam modul dan pelajaran.</li>
                    <li class="mb-3"><strong class="text-light d-block">Latihan langsung</strong>Gunakan latihan interaktif dan editor sesuai dukungan bahasa.</li>
                    <li><strong class="text-light d-block">Bangun karya</strong>Kerjakan tugas dan proyek lalu dapatkan tinjauan instruktur.</li>
                </ul>
            </article>
        </div>
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('courses.index') }}" class="btn btn-success">Jelajahi katalog kursus</a>
    </div>
</x-public-page-layout>
