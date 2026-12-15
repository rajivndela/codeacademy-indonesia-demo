<x-public-page-layout
    title="Harga dan Paket Belajar"
    description="Bandingkan paket belajar CodeAcademy Indonesia yang sedang tersedia."
>
    @if($plans->isNotEmpty())
        <div class="row g-4 justify-content-center">
            @foreach($plans as $plan)
                @php($isFree = $plan->price <= 0)
                <div class="col-md-6 col-xl-4">
                    <article class="plan-card {{ $isFree ? '' : 'plan-card-featured' }} d-flex flex-column h-100 p-4">
                        <h2 class="h4 text-light">{{ $plan->name }}</h2>
                        <p class="text-secondary">{{ $plan->description }}</p>
                        <p class="display-6 fw-bold text-success mt-auto">
                            {{ $isFree ? 'Gratis' : 'Rp'.number_format($plan->price, 0, ',', '.') }}
                            @if(!$isFree)
                                <span class="fs-6 text-secondary fw-normal">/ {{ $plan->billing_cycle === 'yearly' ? 'tahun' : 'bulan' }}</span>
                            @endif
                        </p>
                        <p class="small text-secondary">{{ $isFree ? 'Akses materi dan kursus gratis yang tersedia.' : $plan->duration_days.' hari akses.' }}</p>
                        @auth
                            @if(auth()->user()->hasRole('siswa'))
                                <a class="btn btn-success" href="{{ route('student.premium.index') }}">Lihat paket siswa</a>
                            @else
                                <a class="btn btn-outline-light" href="{{ route('dashboard') }}">Buka dashboard</a>
                            @endif
                        @else
                            <a class="btn btn-success" href="{{ route('register') }}">Daftar untuk mulai</a>
                        @endauth
                    </article>
                </div>
            @endforeach
        </div>
        <p class="small text-secondary text-center mt-4">
            Kursus menengah dan lanjut termasuk paket Premium. Payment gateway belum terhubung, jadi checkout saat ini berstatus pending dan belum membuka akses Premium.
        </p>
    @else
        <div class="empty-state text-secondary">Paket aktif belum tersedia.</div>
    @endif
</x-public-page-layout>
