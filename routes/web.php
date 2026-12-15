<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ManagementController;
use App\Http\Controllers\Admin\PaymentWebhookController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Instructor\AssignmentController as InstructorAssignmentController;
use App\Http\Controllers\Instructor\CourseController as InstructorCourseController;
use App\Http\Controllers\Instructor\DashboardController as InstructorDashboardController;
use App\Http\Controllers\Instructor\ExerciseController as InstructorExerciseController;
use App\Http\Controllers\Instructor\LessonController as InstructorLessonController;
use App\Http\Controllers\Instructor\ModuleController;
use App\Http\Controllers\Instructor\ProjectController as InstructorProjectController;
use App\Http\Controllers\Instructor\QuizController as InstructorQuizController;
use App\Http\Controllers\Instructor\StudentProgressController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\ArticleController as PublicArticleController;
use App\Http\Controllers\Public\CourseController as PublicCourseController;
use App\Http\Controllers\Public\PageController as PublicPageController;
use App\Http\Controllers\Student\AssignmentController as StudentAssignmentController;
use App\Http\Controllers\Student\CertificateController;
use App\Http\Controllers\Student\CodeEditorController;
use App\Http\Controllers\Student\CourseReviewController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\EnrollmentController;
use App\Http\Controllers\Student\ExerciseController as StudentExerciseController;
use App\Http\Controllers\Student\LearningController;
use App\Http\Controllers\Student\NotificationController;
use App\Http\Controllers\Student\PremiumController;
use App\Http\Controllers\Student\ProjectController as StudentProjectController;
use App\Http\Controllers\Student\QuizController as StudentQuizController;
use App\Http\Controllers\Student\TransactionHistoryController;
use App\Models\Article;
use App\Models\Category;
use App\Models\Course;
use App\Models\Plan;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = Category::query()
        ->where('is_active', true)
        ->withCount(['courses' => fn ($query) => $query->where('status', 'published')])
        ->orderBy('name')
        ->get();

    return view('welcome', [
        'plans' => Plan::where('is_active', true)->orderBy('price')->get(),
        'settings' => Setting::pluck('value', 'key'),
        'categories' => $categories,
        'publishedCourseCount' => Course::where('status', 'published')->count(),
        'featuredCourses' => Course::with('category')
            ->where('status', 'published')
            ->latest()
            ->take(3)
            ->get(),
    ]);
})->name('home');

Route::post('/webhooks/payment', [PaymentWebhookController::class, 'handle'])->name('payment.webhook');

Route::get('/robots.txt', fn () => response(
    "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /instruktur/\nDisallow: /siswa/\n",
    200,
    ['Content-Type' => 'text/plain'],
));

Route::get('/sitemap.xml', function () {
    $urls = [
        url('/'),
        url('/kursus'),
        url('/artikel'),
        url('/tentang-kami'),
        url('/kategori'),
        url('/kontak'),
        url('/faq'),
        url('/harga'),
        url('/kebijakan-privasi'),
        url('/syarat-ketentuan'),
        url('/login'),
        url('/register'),
    ];
    foreach (Course::where('status', 'published')->get() as $course) {
        $urls[] = route('courses.show', $course);
    }
    foreach (Article::where('status', 'published')->get() as $article) {
        $urls[] = route('articles.show', $article);
    }
    $items = collect($urls)->map(fn ($url) => '<url><loc>'.e($url).'</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>'
    )->implode('');

    return response(
        '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$items.'</urlset>',
        200,
        ['Content-Type' => 'application/xml'],
    );
});

Route::get('/dashboard', function () {
    $role = request()->user()?->role?->name;

    return match ($role) {
        'administrator' => redirect()->route('admin.dashboard'),
        'instruktur' => redirect()->route('instructor.dashboard'),
        default => redirect()->route('student.dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/kursus', [PublicCourseController::class, 'index'])->name('courses.index');
Route::get('/kursus/{course:slug}', [PublicCourseController::class, 'show'])->name('courses.show');
Route::get('/artikel', [PublicArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{article:slug}', [PublicArticleController::class, 'show'])->name('articles.show');
Route::get('/tentang-kami', [PublicPageController::class, 'about'])->name('pages.about');
Route::get('/kategori', [PublicPageController::class, 'categories'])->name('pages.categories');
Route::get('/kontak', [PublicPageController::class, 'contact'])->name('pages.contact');
Route::get('/faq', [PublicPageController::class, 'faq'])->name('pages.faq');
Route::get('/harga', [PublicPageController::class, 'pricing'])->name('pages.pricing');
Route::get('/kebijakan-privasi', [PublicPageController::class, 'privacy'])->name('pages.privacy');
Route::get('/syarat-ketentuan', [PublicPageController::class, 'terms'])->name('pages.terms');
Route::get('/sertifikat/verifikasi/{certificate:certificate_number}', [CertificateController::class, 'verify'])
    ->name('certificates.verify');

Route::middleware(['auth', 'verified', 'role:administrator'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('courses', AdminCourseController::class);
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::resource('plans', PlanController::class);
    Route::resource('articles', AdminArticleController::class);
    Route::get('/projects', [AdminProjectController::class, 'index'])->name('projects.index');
    Route::get('/courses/{course:slug}/projects', [InstructorProjectController::class, 'index'])->name('projects.manage');
    Route::post('/courses/{course:slug}/projects', [InstructorProjectController::class, 'store'])->name('projects.store');
    Route::put('/courses/{course:slug}/projects/{project}', [InstructorProjectController::class, 'update'])->name('projects.update');
    Route::delete('/courses/{course:slug}/projects/{project}', [InstructorProjectController::class, 'destroy'])->name('projects.destroy');
    Route::get('/courses/{course:slug}/projects/{project}/submissions', [InstructorProjectController::class, 'submissions'])->name('projects.submissions');
    Route::get('/courses/{course:slug}/projects/{project}/submissions/{submission}/file', [InstructorProjectController::class, 'downloadSubmission'])->name('projects.submissions.download');
    Route::post('/courses/{course:slug}/projects/{project}/submissions/{submission}/grade', [InstructorProjectController::class, 'grade'])->name('projects.submissions.grade');
    Route::get('/courses/{course:slug}/quizzes', [InstructorQuizController::class, 'index'])->name('quizzes.index');
    Route::post('/courses/{course:slug}/quizzes', [InstructorQuizController::class, 'store'])->name('quizzes.store');
    Route::put('/courses/{course:slug}/quizzes/{quiz}', [InstructorQuizController::class, 'update'])->name('quizzes.update');
    Route::delete('/courses/{course:slug}/quizzes/{quiz}', [InstructorQuizController::class, 'destroy'])->name('quizzes.destroy');
    Route::post('/courses/{course:slug}/quizzes/{quiz}/questions', [InstructorQuizController::class, 'addQuestion'])->name('quizzes.questions.store');
    Route::put('/courses/{course:slug}/quizzes/{quiz}/questions/{question}', [InstructorQuizController::class, 'updateQuestion'])->name('quizzes.questions.update');
    Route::delete('/courses/{course:slug}/quizzes/{quiz}/questions/{question}', [InstructorQuizController::class, 'destroyQuestion'])->name('quizzes.questions.destroy');
    Route::get('/courses/{course:slug}/modules', [ModuleController::class, 'index'])->name('modules.index');
    Route::post('/courses/{course:slug}/modules', [ModuleController::class, 'store'])->name('modules.store');
    Route::put('/courses/{course:slug}/modules/{module}', [ModuleController::class, 'update'])->name('modules.update');
    Route::delete('/courses/{course:slug}/modules/{module}', [ModuleController::class, 'destroy'])->name('modules.destroy');
    Route::get('/courses/{course:slug}/lessons', [InstructorLessonController::class, 'index'])->name('lessons.index');
    Route::get('/courses/{course:slug}/lessons/create', [InstructorLessonController::class, 'create'])->name('lessons.create');
    Route::post('/courses/{course:slug}/lessons', [InstructorLessonController::class, 'store'])->name('lessons.store');
    Route::get('/courses/{course:slug}/lessons/{lesson}/edit', [InstructorLessonController::class, 'edit'])->name('lessons.edit');
    Route::put('/courses/{course:slug}/lessons/{lesson}', [InstructorLessonController::class, 'update'])->name('lessons.update');
    Route::delete('/courses/{course:slug}/lessons/{lesson}', [InstructorLessonController::class, 'destroy'])->name('lessons.destroy');
    Route::delete('/courses/{course:slug}/lessons/{lesson}/videos/{video}', [InstructorLessonController::class, 'destroyVideo'])->name('lessons.videos.destroy');
    Route::get('/courses/{course:slug}/lessons/{lesson}/exercises', [InstructorExerciseController::class, 'index'])->name('exercises.index');
    Route::post('/courses/{course:slug}/lessons/{lesson}/exercises', [InstructorExerciseController::class, 'store'])->name('exercises.store');
    Route::put('/courses/{course:slug}/lessons/{lesson}/exercises/{exercise}', [InstructorExerciseController::class, 'update'])->name('exercises.update');
    Route::delete('/courses/{course:slug}/lessons/{lesson}/exercises/{exercise}', [InstructorExerciseController::class, 'destroy'])->name('exercises.destroy');
    Route::get('/courses/{course:slug}/lessons/{lesson}/exercises/{exercise}/submissions', [InstructorExerciseController::class, 'submissions'])->name('exercises.submissions');
    Route::post('/courses/{course:slug}/lessons/{lesson}/exercises/{exercise}/submissions/{submission}/grade', [InstructorExerciseController::class, 'grade'])->name('exercises.grade');
    Route::get('/courses/{course:slug}/assignments', [InstructorAssignmentController::class, 'index'])->name('assignments.index');
    Route::post('/courses/{course:slug}/assignments', [InstructorAssignmentController::class, 'store'])->name('assignments.store');
    Route::put('/courses/{course:slug}/assignments/{assignment}', [InstructorAssignmentController::class, 'update'])->name('assignments.update');
    Route::delete('/courses/{course:slug}/assignments/{assignment}', [InstructorAssignmentController::class, 'destroy'])->name('assignments.destroy');
    Route::get('/courses/{course:slug}/assignments/{assignment}/submissions', [InstructorAssignmentController::class, 'submissions'])->name('assignments.submissions');
    Route::get('/courses/{course:slug}/assignments/{assignment}/submissions/{submission}/file', [InstructorAssignmentController::class, 'downloadSubmission'])->name('assignments.submissions.download');
    Route::post('/courses/{course:slug}/assignments/{assignment}/submissions/{submission}/grade', [InstructorAssignmentController::class, 'grade'])->name('assignments.grade');
    Route::get('/transactions', [ManagementController::class, 'transactions'])->name('transactions.index');
    Route::post('/transactions/{transaction}/verify', [ManagementController::class, 'verifyPayment'])->name('transactions.verify');
    Route::get('/certificates', [AdminCertificateController::class, 'index'])->name('certificates.index');
    Route::get('/audit', [ManagementController::class, 'audit'])->name('audit.index');
    Route::get('/settings', [ManagementController::class, 'settings'])->name('settings.index');
    Route::post('/settings', [ManagementController::class, 'updateSettings'])->name('settings.update');
    Route::get('/reports', [ManagementController::class, 'reports'])->name('reports.index');
    Route::get('/notifications', [ManagementController::class, 'notifications'])->name('notifications.index');
    Route::post('/notifications', [ManagementController::class, 'sendNotification'])->name('notifications.send');
});

Route::middleware(['auth', 'verified', 'role:instruktur'])->prefix('instruktur')->name('instructor.')->group(function () {
    Route::get('/dashboard', [InstructorDashboardController::class, 'index'])->name('dashboard');
    Route::resource('courses', InstructorCourseController::class);
    Route::get('/kursus/{course:slug}/pelajaran', [InstructorLessonController::class, 'index'])->name('lessons.index');
    Route::get('/kursus/{course:slug}/pelajaran/tambah', [InstructorLessonController::class, 'create'])->name('lessons.create');
    Route::post('/kursus/{course:slug}/pelajaran', [InstructorLessonController::class, 'store'])->name('lessons.store');
    Route::get('/kursus/{course:slug}/pelajaran/{lesson}/edit', [InstructorLessonController::class, 'edit'])->name('lessons.edit');
    Route::put('/kursus/{course:slug}/pelajaran/{lesson}', [InstructorLessonController::class, 'update'])->name('lessons.update');
    Route::delete('/kursus/{course:slug}/pelajaran/{lesson}', [InstructorLessonController::class, 'destroy'])->name('lessons.destroy');
    Route::delete('/kursus/{course:slug}/pelajaran/{lesson}/video/{video}', [InstructorLessonController::class, 'destroyVideo'])->name('lessons.videos.destroy');
    Route::get('/kursus/{course:slug}/pelajaran/{lesson}/latihan', [InstructorExerciseController::class, 'index'])->name('exercises.index');
    Route::post('/kursus/{course:slug}/pelajaran/{lesson}/latihan', [InstructorExerciseController::class, 'store'])->name('exercises.store');
    Route::put('/kursus/{course:slug}/pelajaran/{lesson}/latihan/{exercise}', [InstructorExerciseController::class, 'update'])->name('exercises.update');
    Route::delete('/kursus/{course:slug}/pelajaran/{lesson}/latihan/{exercise}', [InstructorExerciseController::class, 'destroy'])->name('exercises.destroy');
    Route::get('/kursus/{course:slug}/pelajaran/{lesson}/latihan/{exercise}/pengumpulan', [InstructorExerciseController::class, 'submissions'])->name('exercises.submissions');
    Route::post('/kursus/{course:slug}/pelajaran/{lesson}/latihan/{exercise}/pengumpulan/{submission}/nilai', [InstructorExerciseController::class, 'grade'])->name('exercises.grade');
    Route::get('/kursus/{course:slug}/kuis', [InstructorQuizController::class, 'index'])->name('quizzes.index');
    Route::post('/kursus/{course:slug}/kuis', [InstructorQuizController::class, 'store'])->name('quizzes.store');
    Route::put('/kursus/{course:slug}/kuis/{quiz}', [InstructorQuizController::class, 'update'])->name('quizzes.update');
    Route::delete('/kursus/{course:slug}/kuis/{quiz}', [InstructorQuizController::class, 'destroy'])->name('quizzes.destroy');
    Route::post('/kursus/{course:slug}/kuis/{quiz}/pertanyaan', [InstructorQuizController::class, 'addQuestion'])->name('quizzes.questions.store');
    Route::put('/kursus/{course:slug}/kuis/{quiz}/pertanyaan/{question}', [InstructorQuizController::class, 'updateQuestion'])->name('quizzes.questions.update');
    Route::delete('/kursus/{course:slug}/kuis/{quiz}/pertanyaan/{question}', [InstructorQuizController::class, 'destroyQuestion'])->name('quizzes.questions.destroy');
    Route::get('/kursus/{course:slug}/modul', [ModuleController::class, 'index'])->name('modules.index');
    Route::post('/kursus/{course:slug}/modul', [ModuleController::class, 'store'])->name('modules.store');
    Route::put('/kursus/{course:slug}/modul/{module}', [ModuleController::class, 'update'])->name('modules.update');
    Route::delete('/kursus/{course:slug}/modul/{module}', [ModuleController::class, 'destroy'])->name('modules.destroy');
    Route::get('/kursus/{course:slug}/tugas', [InstructorAssignmentController::class, 'index'])->name('assignments.index');
    Route::post('/kursus/{course:slug}/tugas', [InstructorAssignmentController::class, 'store'])->name('assignments.store');
    Route::put('/kursus/{course:slug}/tugas/{assignment}', [InstructorAssignmentController::class, 'update'])->name('assignments.update');
    Route::delete('/kursus/{course:slug}/tugas/{assignment}', [InstructorAssignmentController::class, 'destroy'])->name('assignments.destroy');
    Route::get('/kursus/{course:slug}/tugas/{assignment}/submission', [InstructorAssignmentController::class, 'submissions'])->name('assignments.submissions');
    Route::get('/kursus/{course:slug}/tugas/{assignment}/submission/{submission}/file', [InstructorAssignmentController::class, 'downloadSubmission'])->name('assignments.submissions.download');
    Route::post('/kursus/{course:slug}/tugas/{assignment}/submission/{submission}/nilai', [InstructorAssignmentController::class, 'grade'])->name('assignments.grade');
    Route::get('/kursus/{course:slug}/siswa', [StudentProgressController::class, 'index'])->name('students.index');
    Route::get('/kursus/{course:slug}/proyek', [InstructorProjectController::class, 'index'])->name('projects.index');
    Route::post('/kursus/{course:slug}/proyek', [InstructorProjectController::class, 'store'])->name('projects.store');
    Route::put('/kursus/{course:slug}/proyek/{project}', [InstructorProjectController::class, 'update'])->name('projects.update');
    Route::delete('/kursus/{course:slug}/proyek/{project}', [InstructorProjectController::class, 'destroy'])->name('projects.destroy');
    Route::get('/kursus/{course:slug}/proyek/{project}/pengumpulan', [InstructorProjectController::class, 'submissions'])->name('projects.submissions');
    Route::get('/kursus/{course:slug}/proyek/{project}/pengumpulan/{submission}/file', [InstructorProjectController::class, 'downloadSubmission'])->name('projects.submissions.download');
    Route::post('/kursus/{course:slug}/proyek/{project}/pengumpulan/{submission}/nilai', [InstructorProjectController::class, 'grade'])->name('projects.submissions.grade');
});

Route::middleware(['auth', 'verified', 'role:siswa'])->prefix('siswa')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::post('/kursus/{course:slug}/daftar', [EnrollmentController::class, 'store'])->name('courses.enroll');
    Route::post('/kursus/{course:slug}/ulasan', [CourseReviewController::class, 'store'])->name('courses.reviews.store');
    Route::get('/kursus/{course:slug}/pelajaran/{lesson}', [LearningController::class, 'show'])->name('learning.lesson');
    Route::post('/kursus/{course:slug}/pelajaran/{lesson}/selesai', [LearningController::class, 'complete'])->name('learning.complete');
    Route::get('/kursus/{course:slug}/pelajaran/{lesson}/video/{video}', [LearningController::class, 'video'])->name('learning.video');
    Route::get('/kursus/{course:slug}/pelajaran/{lesson}/video/{video}/thumbnail', [LearningController::class, 'videoThumbnail'])->name('learning.video.thumbnail');
    Route::post('/kursus/{course:slug}/pelajaran/{lesson}/video/{video}/progress', [LearningController::class, 'saveVideoProgress'])
        ->middleware('throttle:60,1')
        ->name('learning.video.progress');
    Route::post('/kursus/{course:slug}/pelajaran/{lesson}/latihan/{exercise}/run', [StudentExerciseController::class, 'run'])
        ->middleware('throttle:10,1')
        ->name('exercises.run');
    Route::post('/kursus/{course:slug}/pelajaran/{lesson}/latihan/{exercise}/kirim', [StudentExerciseController::class, 'submit'])
        ->middleware('throttle:10,1')
        ->name('exercises.submit');
    Route::get('/kursus/{course:slug}/lampiran/{attachment}', [LearningController::class, 'download'])->name('learning.attachment');
    Route::get('/editor', [CodeEditorController::class, 'index'])->name('editor');
    Route::post('/editor/run', [CodeEditorController::class, 'run'])
        ->middleware('throttle:10,1')
        ->name('editor.run');
    Route::post('/editor/clue', [CodeEditorController::class, 'clue'])
        ->middleware('throttle:60,1')
        ->name('editor.clue');
    Route::get('/kuis/{quiz}', [StudentQuizController::class, 'show'])->name('quiz.show');
    Route::post('/kuis/{quiz}/mulai', [StudentQuizController::class, 'start'])->name('quiz.start');
    Route::get('/kuis/{quiz}/percobaan/{attempt}', [StudentQuizController::class, 'attempt'])->name('quiz.attempt');
    Route::post('/kuis/{quiz}/percobaan/{attempt}/kirim', [StudentQuizController::class, 'submit'])->name('quiz.submit');
    Route::get('/kuis/{quiz}/percobaan/{attempt}/hasil', [StudentQuizController::class, 'result'])->name('quiz.result');
    Route::get('/premium', [PremiumController::class, 'index'])->name('premium.index');
    Route::get('/transaksi', TransactionHistoryController::class)->name('transactions.index');
    Route::get('/proyek', [StudentProjectController::class, 'index'])->name('projects.index');
    Route::post('/kursus/{course:slug}/proyek/{project}/kumpulkan', [StudentProjectController::class, 'submit'])->name('projects.submit');
    Route::get('/kursus/{course:slug}/proyek/{project}/file', [StudentProjectController::class, 'download'])->name('projects.download');
    Route::post('/premium/{plan:slug}/checkout', [PremiumController::class, 'checkout'])->name('premium.checkout');
    Route::post('/premium/batalkan', [PremiumController::class, 'cancel'])->name('premium.cancel');
    Route::get('/tugas', [StudentAssignmentController::class, 'mine'])->name('assignments.mine');
    Route::get('/kursus/{course:slug}/tugas', [StudentAssignmentController::class, 'index'])->name('assignments.index');
    Route::post('/kursus/{course:slug}/tugas/{assignment}/kumpulkan', [StudentAssignmentController::class, 'submit'])->name('assignments.submit');
    Route::get('/kursus/{course:slug}/tugas/{assignment}/file', [StudentAssignmentController::class, 'download'])->name('assignments.download');
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/{notification}/baca', [NotificationController::class, 'read'])->name('notifications.read');
    Route::get('/sertifikat', [CertificateController::class, 'index'])->name('certificates.index');
    Route::post('/kursus/{course:slug}/sertifikat', [CertificateController::class, 'generate'])->name('certificates.generate');
    Route::get('/sertifikat/{certificate:certificate_number}', [CertificateController::class, 'show'])->name('certificates.show');
    Route::get('/sertifikat/{certificate:certificate_number}/download', [CertificateController::class, 'download'])->name('certificates.download');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
