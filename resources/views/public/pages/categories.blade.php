<x-public-page-layout
    title="Kategori Belajar"
    description="Pilih bidang pemrograman dan teknologi yang ingin dipelajari."
>
    @if($categories->isNotEmpty())
        <div class="row g-3">
            @foreach($categories as $category)
                <div class="col-sm-6 col-lg-4">
                    <a href="{{ route('courses.index', ['category' => $category->id]) }}"
                       class="feature-card d-flex h-100 align-items-center gap-3 p-4 text-decoration-none">
                        <span class="feature-icon flex-shrink-0"><i class="bi bi-code-square"></i></span>
                        <span>
                            <strong class="d-block text-light">{{ $category->name }}</strong>
                            <small class="text-secondary">{{ $category->courses_count }} kursus tersedia</small>
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state text-secondary">Kategori aktif belum tersedia.</div>
    @endif
</x-public-page-layout>
