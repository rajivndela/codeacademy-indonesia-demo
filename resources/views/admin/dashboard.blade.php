<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0 text-white">Dashboard Administrator</h2>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="row g-3">
            @foreach ([['Pengguna',$totalUsers,'bi-people'],['Siswa',$totalStudents,'bi-mortarboard'],['Instruktur',$totalInstructors,'bi-person-workspace'],['Kursus',$totalCourses,'bi-journal-code']] as [$label, $value, $icon])
                <div class="col-sm-6 col-xl-3">
                    <div class="card text-white border-0 shadow-sm" style="background:#101713">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div><small class="text-secondary">{{ $label }}</small><h3 class="mb-0">{{ $value }}</h3></div>
                            <i class="bi {{ $icon }} fs-2 text-success"></i>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="row g-3 mt-2">
            <div class="col-lg-8">
                <div class="card border-secondary text-white" style="background:#101713">
                    <div class="card-body">
                        <h5 class="mb-3">Aktivitas Platform</h5>
                        <canvas id="adminChart" height="120"
                            data-users="{{ $totalUsers }}"
                            data-students="{{ $totalStudents }}"
                            data-instructors="{{ $totalInstructors }}"
                            data-courses="{{ $totalCourses }}"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-secondary text-white h-100" style="background:#101713">
                    <div class="card-body">
                        <small class="text-secondary">Total Pendaftaran</small>
                        <h2 class="text-success">{{ $totalEnrollments }}</h2>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-light btn-sm mt-3">Kelola Kategori</a>
                        <a href="{{ route('admin.courses.index') }}" class="btn btn-success btn-sm mt-3 ms-2">Kelola Kursus</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
