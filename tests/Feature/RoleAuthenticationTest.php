<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Module;
use App\Models\Plan;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CurriculumCategoriesSeeder;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoleAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_curriculum_category_seeder_creates_twenty_categories_idempotently(): void
    {
        $this->seed(CurriculumCategoriesSeeder::class);
        $this->seed(CurriculumCategoriesSeeder::class);

        $this->assertDatabaseCount('categories', 20);
        $this->assertDatabaseHas('categories', [
            'slug' => 'html-fundamental',
            'name' => 'HTML Fundamental',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('categories', [
            'slug' => 'cloud-devops',
            'name' => 'Cloud & DevOps',
            'is_active' => true,
        ]);
    }

    public function test_login_redirects_administrator_to_admin_dashboard(): void
    {
        $role = Role::create(['name' => 'administrator']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_redirects_instructor_to_instructor_dashboard(): void
    {
        $role = Role::create(['name' => 'instruktur']);
        $user = User::factory()->create([
            'role_id' => $role->id,
            'email_verified_at' => now(),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/instruktur/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_redirects_student_to_student_dashboard(): void
    {
        $role = Role::create(['name' => 'siswa']);
        $user = User::factory()->create([
            'role_id' => $role->id,
            'email_verified_at' => now(),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/siswa/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_student_cannot_open_admin_dashboard(): void
    {
        $role = Role::create(['name' => 'siswa']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_administrator_can_create_users_with_selected_roles(): void
    {
        Notification::fake();
        $adminRole = Role::create(['name' => 'administrator']);
        $instructorRole = Role::create(['name' => 'instruktur']);
        $admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'username' => 'admin-user',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Instruktur Baru',
                'username' => 'instruktur-baru',
                'email' => 'instruktur-baru@example.test',
                'phone' => '08123456789',
                'role_id' => $instructorRole->id,
                'password' => 'safe-password-123',
                'password_confirmation' => 'safe-password-123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'instruktur-baru@example.test')->firstOrFail();
        $this->assertSame('instruktur', $user->role->name);
        $this->assertTrue(Hash::check('safe-password-123', $user->password));
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_administrator_email_change_requires_verification_again(): void
    {
        Notification::fake();
        $adminRole = Role::create(['name' => 'administrator']);
        $studentRole = Role::create(['name' => 'siswa']);
        $admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'email_verified_at' => now(),
        ]);
        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'username' => 'student-to-update',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $student), [
                'name' => $student->name,
                'username' => 'student-updated',
                'email' => 'email-baru@example.test',
                'role_id' => $studentRole->id,
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('admin.users.index'));

        $student->refresh();
        $this->assertSame('email-baru@example.test', $student->email);
        $this->assertNull($student->email_verified_at);
        Notification::assertSentTo($student, VerifyEmail::class);
    }

    public function test_administrator_cannot_demote_their_own_account_from_user_management(): void
    {
        $adminRole = Role::create(['name' => 'administrator']);
        $studentRole = Role::create(['name' => 'siswa']);
        $admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'username' => 'admin-self',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'username' => $admin->username,
                'email' => $admin->email,
                'role_id' => $studentRole->id,
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertSessionHas('error');

        $this->assertSame('administrator', $admin->fresh()->role->name);
    }

    public function test_instructor_dashboard_counts_unique_students_and_all_courses(): void
    {
        $instructorRole = Role::create(['name' => 'instruktur']);
        $studentRole = Role::create(['name' => 'siswa']);
        $instructor = User::factory()->create([
            'role_id' => $instructorRole->id,
            'email_verified_at' => now(),
        ]);
        $student = User::factory()->create(['role_id' => $studentRole->id]);
        $category = Category::create([
            'name' => 'Dashboard Testing',
            'slug' => 'dashboard-testing',
            'is_active' => true,
        ]);
        $publishedCourse = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'Published Dashboard Course',
            'slug' => 'published-dashboard-course',
            'description' => 'Kursus yang dipublikasikan.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 30,
        ]);
        $draftCourse = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'Draft Dashboard Course',
            'slug' => 'draft-dashboard-course',
            'description' => 'Kursus yang belum dipublikasikan.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'draft',
            'duration_minutes' => 30,
        ]);
        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $publishedCourse->id,
            'enrolled_at' => now(),
        ]);
        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $draftCourse->id,
            'enrolled_at' => now(),
        ]);

        $this->actingAs($instructor)
            ->get('/instruktur/dashboard')
            ->assertOk()
            ->assertViewHas('totalCourses', 2)
            ->assertViewHas('publishedCourses', 1)
            ->assertViewHas('totalStudents', 1);
    }

    public function test_instructor_course_show_redirects_to_edit_and_rejects_other_instructors_courses(): void
    {
        $instructorRole = Role::create(['name' => 'instruktur']);
        $instructor = User::factory()->create([
            'role_id' => $instructorRole->id,
            'email_verified_at' => now(),
        ]);
        $otherInstructor = User::factory()->create([
            'role_id' => $instructorRole->id,
            'email_verified_at' => now(),
        ]);
        $category = Category::create([
            'name' => 'Course Show Testing',
            'slug' => 'course-show-testing',
            'is_active' => true,
        ]);
        $ownedCourse = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'Owned Course',
            'slug' => 'owned-course',
            'description' => 'Kursus milik instruktur.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'draft',
            'duration_minutes' => 30,
        ]);
        $otherCourse = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $otherInstructor->id,
            'title' => 'Other Course',
            'slug' => 'other-course',
            'description' => 'Kursus instruktur lain.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'draft',
            'duration_minutes' => 30,
        ]);

        $this->actingAs($instructor)
            ->get(route('instructor.courses.show', $ownedCourse))
            ->assertRedirect(route('instructor.courses.edit', $ownedCourse));

        $this->actingAs($instructor)
            ->get(route('instructor.courses.show', $otherCourse))
            ->assertForbidden();
    }

    public function test_landing_page_is_rendered(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Belajar coding.')
            ->assertSee('Kursus tersedia')
            ->assertSee('data-aos="fade-up"', false)
            ->assertSee('class="terminal-cursor"', false)
            ->assertDontSee('10+');
    }

    public function test_published_course_catalog_is_available(): void
    {
        $role = Role::create(['name' => 'instruktur']);
        $instructor = User::factory()->create(['role_id' => $role->id]);
        $category = Category::create([
            'name' => 'PHP Programming',
            'slug' => 'php-programming',
            'is_active' => true,
        ]);
        $freeCourse = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'PHP Dasar',
            'slug' => 'php-dasar',
            'description' => 'Belajar PHP dari dasar.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 60,
        ]);
        $premiumCourse = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'PHP Premium',
            'slug' => 'php-premium',
            'description' => 'Materi lanjutan PHP.',
            'level' => 'menengah',
            'is_premium' => true,
            'price' => 50000,
            'status' => 'published',
            'duration_minutes' => 90,
        ]);

        $this->get('/kursus')
            ->assertOk()
            ->assertSee('PHP Dasar')
            ->assertSee('PHP Premium');
        $this->get('/kursus?access=free')
            ->assertOk()
            ->assertSee('PHP Dasar')
            ->assertDontSee('PHP Premium');
        $this->get('/kursus?access=premium')
            ->assertOk()
            ->assertSee('PHP Premium')
            ->assertDontSee('PHP Dasar');

        $this->get(route('courses.show', $freeCourse))
            ->assertOk()
            ->assertSee('Daftar untuk mulai belajar');
        $studentRole = Role::create(['name' => 'siswa']);
        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'email_verified_at' => now(),
        ]);
        $this->actingAs($student)
            ->get(route('courses.show', $premiumCourse))
            ->assertOk()
            ->assertSee('Kursus ini memerlukan langganan premium aktif.');
        $this->actingAs($student)
            ->post(route('student.courses.enroll', $premiumCourse))
            ->assertStatus(402);
    }

    public function test_enrolled_student_can_create_and_update_course_review(): void
    {
        $studentRole = Role::create(['name' => 'siswa']);
        $instructorRole = Role::create(['name' => 'instruktur']);
        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'email_verified_at' => now(),
        ]);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $category = Category::create(['name' => 'Ulasan', 'slug' => 'ulasan', 'is_active' => true]);
        $course = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'Kursus Ulasan',
            'slug' => 'kursus-ulasan',
            'description' => 'Kursus yang dapat diulas.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 30,
        ]);

        $this->actingAs($student)
            ->post(route('student.courses.reviews.store', $course), ['rating' => 5, 'comment' => 'Sangat membantu.'])
            ->assertForbidden();

        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);
        $this->actingAs($student)
            ->post(route('student.courses.reviews.store', $course), ['rating' => 5, 'comment' => 'Sangat membantu.'])
            ->assertSessionHas('success');

        $this->actingAs($student)
            ->post(route('student.courses.reviews.store', $course), ['rating' => 4, 'comment' => 'Materi jelas.'])
            ->assertSessionHas('success');

        $this->assertDatabaseCount('reviews', 1);
        $this->assertDatabaseHas('reviews', [
            'user_id' => $student->id,
            'course_id' => $course->id,
            'rating' => 4,
            'comment' => 'Materi jelas.',
        ]);

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Materi jelas.')
            ->assertSee('4.0');
    }

    public function test_instructor_can_manage_quiz_and_question_until_attempts_exist(): void
    {
        $instructorRole = Role::create(['name' => 'instruktur']);
        $instructor = User::factory()->create([
            'role_id' => $instructorRole->id,
            'email_verified_at' => now(),
        ]);
        $category = Category::create(['name' => 'Kuis', 'slug' => 'kuis', 'is_active' => true]);
        $course = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'Kursus Kuis',
            'slug' => 'kursus-kuis',
            'description' => 'Kursus untuk pengujian pengelolaan kuis.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 30,
        ]);
        $quiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'Kuis Awal',
            'type' => 'quiz',
            'passing_grade' => 70,
            'attempt_limit' => 3,
            'shuffle_questions' => false,
        ]);

        $this->actingAs($instructor)
            ->post(route('instructor.quizzes.questions.store', [$course, $quiz]), [
                'question_text' => 'Sebutkan tag pembuka judul.',
                'type' => 'short_answer',
                'correct_answer' => '<h1>',
                'points' => 2,
            ])
            ->assertSessionHas('success');

        $question = $quiz->questions()->firstOrFail();
        $this->assertDatabaseHas('question_options', [
            'question_id' => $question->id,
            'option_text' => '<h1>',
            'is_correct' => true,
        ]);

        $this->actingAs($instructor)
            ->put(route('instructor.quizzes.questions.update', [$course, $quiz, $question]), [
                'question_text' => 'Sebutkan tag judul utama.',
                'type' => 'short_answer',
                'correct_answer' => '<h1>',
                'points' => 3,
            ])
            ->assertSessionHas('success');

        $this->actingAs($instructor)
            ->put(route('instructor.quizzes.update', [$course, $quiz]), [
                'title' => 'Kuis Dasar',
                'description' => 'Deskripsi kuis yang diperbarui.',
                'type' => 'exam',
                'duration_minutes' => 20,
                'passing_grade' => 80,
                'attempt_limit' => 2,
                'shuffle_questions' => '1',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('quizzes', [
            'id' => $quiz->id,
            'title' => 'Kuis Dasar',
            'type' => 'exam',
            'shuffle_questions' => true,
        ]);

        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => User::factory()->create()->id,
            'started_at' => now(),
        ]);

        $this->actingAs($instructor)
            ->delete(route('instructor.quizzes.questions.destroy', [$course, $quiz, $question]))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('questions', ['id' => $question->id]);
    }

    public function test_student_can_enroll_in_free_course(): void
    {
        $studentRole = Role::create(['name' => 'siswa']);
        $instructorRole = Role::create(['name' => 'instruktur']);
        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'email_verified_at' => now(),
        ]);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $category = Category::create([
            'name' => 'JavaScript',
            'slug' => 'javascript',
            'is_active' => true,
        ]);
        $course = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'JavaScript Dasar',
            'slug' => 'javascript-dasar',
            'description' => 'Belajar JavaScript.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 60,
        ]);

        $this->actingAs($student)
            ->post('/siswa/kursus/javascript-dasar/daftar')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('enrollments', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_enrolled_student_can_open_lesson_and_mark_it_complete(): void
    {
        $studentRole = Role::create(['name' => 'siswa']);
        $instructorRole = Role::create(['name' => 'instruktur']);
        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'email_verified_at' => now(),
        ]);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $category = Category::create(['name' => 'HTML', 'slug' => 'html', 'is_active' => true]);
        $course = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'HTML Dasar',
            'slug' => 'html-dasar',
            'description' => 'Belajar HTML.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 30,
        ]);
        $module = Module::create([
            'course_id' => $course->id,
            'title' => 'Pengenalan',
            'sort_order' => 1,
        ]);
        $lesson = Lesson::create([
            'course_module_id' => $module->id,
            'title' => 'Elemen HTML',
            'slug' => 'elemen-html',
            'content' => 'HTML menyusun struktur halaman.',
            'duration_minutes' => 10,
            'sort_order' => 1,
            'is_free' => true,
        ]);
        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);

        $this->actingAs($student)
            ->get('/siswa/dashboard')
            ->assertOk()
            ->assertSee('HTML Dasar')
            ->assertSee('Lanjutkan belajar');

        $this->actingAs($student)
            ->get("/siswa/kursus/{$course->slug}/pelajaran/{$lesson->id}")
            ->assertOk()
            ->assertSee('Elemen HTML');

        $this->actingAs($student)
            ->post("/siswa/kursus/{$course->slug}/pelajaran/{$lesson->id}/selesai")
            ->assertSessionHas('success');

        $this->assertDatabaseHas('lesson_progress', [
            'user_id' => $student->id,
            'lesson_id' => $lesson->id,
            'is_completed' => true,
        ]);
        $enrollment = Enrollment::where('user_id', $student->id)
            ->where('course_id', $course->id)
            ->firstOrFail();
        $this->assertNotNull($enrollment->completed_at);
    }

    public function test_student_editor_is_rendered_for_authenticated_user(): void
    {
        $role = Role::create(['name' => 'siswa']);
        $student = User::factory()->create([
            'role_id' => $role->id,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($student)
            ->get('/siswa/editor')
            ->assertOk()
            ->assertSee('Code Editor');
    }

    public function test_quiz_answer_is_graded_on_server(): void
    {
        $studentRole = Role::create(['name' => 'siswa']);
        $instructorRole = Role::create(['name' => 'instruktur']);
        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'email_verified_at' => now(),
        ]);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $category = Category::create(['name' => 'PHP', 'slug' => 'php-test', 'is_active' => true]);
        $course = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'PHP Test',
            'slug' => 'php-test',
            'description' => 'Kuis PHP.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 30,
        ]);
        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);
        $module = Module::create([
            'course_id' => $course->id,
            'title' => 'Dasar kuis',
            'sort_order' => 1,
        ]);
        $lesson = Lesson::create([
            'course_module_id' => $module->id,
            'title' => 'Materi sebelum ujian',
            'slug' => 'materi-sebelum-ujian',
            'content' => 'Materi sudah selesai.',
            'duration_minutes' => 10,
            'sort_order' => 1,
            'is_free' => true,
        ]);
        LessonProgress::create([
            'user_id' => $student->id,
            'lesson_id' => $lesson->id,
            'is_completed' => true,
            'completed_at' => now(),
        ]);
        $quiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'Kuis PHP',
            'type' => 'exam',
            'duration_minutes' => 15,
            'passing_grade' => 70,
            'attempt_limit' => 3,
            'shuffle_questions' => true,
        ]);
        $question = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'PHP singkatan dari?',
            'type' => 'multiple_choice',
            'points' => 1,
        ]);
        $correct = QuestionOption::create([
            'question_id' => $question->id,
            'option_text' => 'PHP: Hypertext Preprocessor',
            'is_correct' => true,
        ]);
        QuestionOption::create([
            'question_id' => $question->id,
            'option_text' => 'Personal Home Page',
            'is_correct' => false,
        ]);
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $student->id,
            'started_at' => now(),
        ]);

        $this->actingAs($student)
            ->get("/siswa/kuis/{$quiz->id}/percobaan/{$attempt->id}")
            ->assertOk()
            ->assertSee('quiz-countdown')
            ->assertSee('Memuat waktu…')
            ->assertSee('PHP: Hypertext Preprocessor')
            ->assertSee('Personal Home Page');

        $this->actingAs($student)
            ->post("/siswa/kuis/{$quiz->id}/percobaan/{$attempt->id}/kirim", [
                'answers' => [$question->id => QuestionOption::where('question_id', $question->id)->where('is_correct', false)->value('id')],
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('quiz_attempts', [
            'id' => $attempt->id,
            'passed' => false,
        ]);
        $this->assertNull(Enrollment::where('user_id', $student->id)->where('course_id', $course->id)->firstOrFail()->completed_at);

        $passingAttempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $student->id,
            'started_at' => now(),
        ]);
        $this->actingAs($student)
            ->post("/siswa/kuis/{$quiz->id}/percobaan/{$passingAttempt->id}/kirim", [
                'answers' => [$question->id => $correct->id],
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('quiz_attempts', [
            'id' => $passingAttempt->id,
            'passed' => true,
        ]);
        $this->assertNotNull(Enrollment::where('user_id', $student->id)->where('course_id', $course->id)->firstOrFail()->completed_at);

        $expiredAttempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $student->id,
            'started_at' => now()->subMinutes(16),
        ]);
        $this->actingAs($student)
            ->post("/siswa/kuis/{$quiz->id}/percobaan/{$expiredAttempt->id}/kirim", [
                'answers' => [$question->id => $correct->id],
            ])
            ->assertRedirect(route('student.quiz.result', [$quiz, $expiredAttempt]));

        $this->assertDatabaseHas('quiz_attempts', [
            'id' => $expiredAttempt->id,
            'passed' => false,
            'score' => 0,
        ]);
        $this->actingAs($student)
            ->get(route('student.quiz.result', [$quiz, $expiredAttempt]))
            ->assertOk()
            ->assertSee('Waktu pengerjaan habis');
    }

    public function test_premium_checkout_remains_pending_without_gateway(): void
    {
        $role = Role::create(['name' => 'siswa']);
        $student = User::factory()->create([
            'role_id' => $role->id,
            'email_verified_at' => now(),
        ]);
        $plan = Plan::create([
            'name' => 'Premium Test',
            'slug' => 'premium-test',
            'billing_cycle' => 'monthly',
            'price' => 50000,
            'duration_days' => 30,
            'is_active' => true,
        ]);

        $this->actingAs($student)
            ->post("/siswa/premium/{$plan->slug}/checkout")
            ->assertSessionHas('warning');

        $this->assertDatabaseHas('transactions', [
            'user_id' => $student->id,
            'plan_id' => $plan->id,
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $student->id,
            'plan_id' => $plan->id,
            'status' => 'pending',
        ]);
    }

    public function test_certificate_is_not_issued_before_lesson_completion(): void
    {
        $studentRole = Role::create(['name' => 'siswa']);
        $instructorRole = Role::create(['name' => 'instruktur']);
        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'email_verified_at' => now(),
        ]);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $category = Category::create(['name' => 'Certificate Test', 'slug' => 'certificate-test', 'is_active' => true]);
        $course = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'Kursus Sertifikat',
            'slug' => 'kursus-sertifikat',
            'description' => 'Kursus untuk pengujian sertifikat.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 30,
        ]);
        $module = Module::create([
            'course_id' => $course->id,
            'title' => 'Modul Sertifikat',
            'sort_order' => 1,
        ]);
        $lesson = Lesson::create([
            'course_module_id' => $module->id,
            'title' => 'Pelajaran Sertifikat',
            'slug' => 'pelajaran-sertifikat',
            'content' => 'Materi pengujian.',
            'duration_minutes' => 10,
            'sort_order' => 1,
            'is_free' => true,
        ]);
        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);

        $this->actingAs($student)
            ->post("/siswa/kursus/{$course->slug}/sertifikat")
            ->assertUnprocessable();

        $this->assertDatabaseMissing('certificates', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_code_runner_reports_unavailable_without_docker(): void
    {
        $role = Role::create(['name' => 'siswa']);
        $student = User::factory()->create([
            'role_id' => $role->id,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($student)
            ->postJson('/siswa/editor/run', [
                'language' => 'python',
                'code' => 'print("hello")',
            ])
            ->assertStatus(503)
            ->assertJson([
                'status' => 'unavailable',
            ]);
    }

    public function test_certificate_is_issued_after_completion_and_is_publicly_verifiable(): void
    {
        $studentRole = Role::create(['name' => 'siswa']);
        $instructorRole = Role::create(['name' => 'instruktur']);
        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'email_verified_at' => now(),
        ]);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $category = Category::create(['name' => 'Certificate Success', 'slug' => 'certificate-success', 'is_active' => true]);
        $course = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'Kursus Lulus',
            'slug' => 'kursus-lulus',
            'description' => 'Kursus lulus untuk sertifikat.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 30,
        ]);
        $module = Module::create([
            'course_id' => $course->id,
            'title' => 'Modul Lulus',
            'sort_order' => 1,
        ]);
        $lesson = Lesson::create([
            'course_module_id' => $module->id,
            'title' => 'Pelajaran Lulus',
            'slug' => 'pelajaran-lulus',
            'content' => 'Materi selesai.',
            'duration_minutes' => 10,
            'sort_order' => 1,
            'is_free' => true,
        ]);
        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);
        LessonProgress::create([
            'user_id' => $student->id,
            'lesson_id' => $lesson->id,
            'is_completed' => true,
            'completed_at' => now(),
        ]);

        $this->actingAs($student)
            ->post("/siswa/kursus/{$course->slug}/sertifikat")
            ->assertRedirect();

        $certificate = Certificate::where('user_id', $student->id)
            ->where('course_id', $course->id)
            ->firstOrFail();

        $this->get("/sertifikat/verifikasi/{$certificate->certificate_number}")
            ->assertOk()
            ->assertSee('Sertifikat Terverifikasi')
            ->assertSee($student->name);
    }

    public function test_assignment_files_are_private_authorized_and_resubmission_clears_old_grade(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $studentRole = Role::create(['name' => 'siswa']);
        $instructorRole = Role::create(['name' => 'instruktur']);
        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'email_verified_at' => now(),
        ]);
        $otherStudent = User::factory()->create([
            'role_id' => $studentRole->id,
            'email_verified_at' => now(),
        ]);
        $instructor = User::factory()->create([
            'role_id' => $instructorRole->id,
            'email_verified_at' => now(),
        ]);
        $category = Category::create(['name' => 'Tugas', 'slug' => 'tugas-test', 'is_active' => true]);
        $course = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'Kursus Tugas',
            'slug' => 'kursus-tugas-test',
            'description' => 'Kursus untuk pengujian pengumpulan tugas.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 30,
        ]);
        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);
        Enrollment::create([
            'user_id' => $otherStudent->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);
        $assignment = Assignment::create([
            'course_id' => $course->id,
            'created_by' => $instructor->id,
            'title' => 'Tugas berkas',
            'description' => 'Kirim berkas jawaban.',
            'due_at' => now()->subMinute(),
            'max_score' => 100,
        ]);

        $this->actingAs($student)
            ->post(route('student.assignments.submit', [$course, $assignment]), [
                'answer' => 'Jawaban pertama',
                'file' => UploadedFile::fake()->image('jawaban.png'),
            ])
            ->assertSessionHas('success');

        $submission = AssignmentSubmission::where('assignment_id', $assignment->id)->firstOrFail();
        Storage::disk('local')->assertExists($submission->file_path);
        Storage::disk('public')->assertMissing($submission->file_path);

        $this->actingAs($student)
            ->get(route('student.assignments.index', $course))
            ->assertOk()
            ->assertSee('Terlambat');

        $this->actingAs($otherStudent)
            ->get(route('student.assignments.download', [$course, $assignment]))
            ->assertNotFound();

        $this->actingAs($instructor)
            ->get(route('instructor.assignments.submissions.download', [$course, $assignment, $submission]))
            ->assertDownload('assignment-submission-'.$submission->id.'.png');

        $this->actingAs($instructor)
            ->post(route('instructor.assignments.grade', [$course, $assignment, $submission]), [
                'score' => 85,
                'feedback' => 'Bagus.',
            ])
            ->assertSessionHas('success');

        $this->actingAs($student)
            ->post(route('student.assignments.submit', [$course, $assignment]), [
                'answer' => 'Jawaban revisi',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('assignment_submissions', [
            'id' => $submission->id,
            'answer' => 'Jawaban revisi',
            'file_path' => $submission->file_path,
            'score' => null,
            'feedback' => null,
        ]);
        Storage::disk('local')->assertExists($submission->file_path);

        $this->actingAs($student)
            ->get(route('student.assignments.download', [$course, $assignment]))
            ->assertDownload('assignment-submission-'.$submission->id.'.png');
    }
}
