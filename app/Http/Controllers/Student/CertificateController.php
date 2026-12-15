<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $certificates = Certificate::where('user_id', $request->user()->id)
            ->with('course.instructor')
            ->latest('issued_at')
            ->paginate(12);
        return view('student.certificates.index', compact('certificates'));
    }

    public function generate(Request $request, Course $course): Response
    {
        $enrollment = $request->user()->enrollments()
            ->where('course_id', $course->id)
            ->first();
        abort_unless($enrollment, 403, 'Anda belum terdaftar pada kursus ini.');

        $course->load(['modules.lessons', 'instructor', 'quizzes']);
        $lessons = $course->modules->flatMap->lessons;
        $allLessonsComplete = $lessons->count() > 0
            && LessonProgress::where('user_id', $request->user()->id)
                ->where('is_completed', true)
                ->whereIn('lesson_id', $lessons->pluck('id'))
                ->count() === $lessons->count();

        $requiredExams = $course->quizzes->where('type', 'exam');
        $allExamsPassed = $requiredExams->every(function ($exam) use ($request) {
            return QuizAttempt::where('quiz_id', $exam->id)
                ->where('user_id', $request->user()->id)
                ->where('passed', true)
                ->exists();
        });

        abort_unless(
            $allLessonsComplete && $allExamsPassed,
            422,
            'Sertifikat belum dapat diterbitkan karena persyaratan kursus belum terpenuhi.',
        );

        $certificate = DB::transaction(function () use ($request, $course, $enrollment) {
            $certificate = Certificate::firstOrCreate(
                ['user_id' => $request->user()->id, 'course_id' => $course->id],
                [
                    'certificate_number' => 'CA-' . now()->format('Y') . '-' . strtoupper(Str::random(10)),
                    'issued_at' => now(),
                ],
            );

            $verifyUrl = route('certificates.verify', $certificate->certificate_number);
            $qrSvg = QrCode::format('svg')->size(180)->margin(1)->generate($verifyUrl);
            $qrDataUri = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);

            $pdf = Pdf::loadView('certificates.template', [
                'certificate' => $certificate,
                'student' => $request->user(),
                'course' => $course,
                'verifyUrl' => $verifyUrl,
                'qrDataUri' => $qrDataUri,
            ]);

            $pdfPath = 'certificates/' . $certificate->certificate_number . '.pdf';
            Storage::disk('public')->put($pdfPath, $pdf->output());
            $certificate->update(['pdf_path' => $pdfPath]);

            if (! $enrollment->completed_at) {
                $enrollment->update(['completed_at' => now()]);
            }

            return $certificate;
        });

        return redirect()->route('student.certificates.show', $certificate)
            ->with('success', 'Sertifikat berhasil diterbitkan.');
    }

    public function show(Certificate $certificate): View
    {
        abort_unless($certificate->user_id === auth()->id(), 403);
        $certificate->load(['user', 'course.instructor']);
        return view('student.certificates.show', compact('certificate'));
    }

    public function download(Certificate $certificate): BinaryFileResponse
    {
        abort_unless($certificate->user_id === auth()->id(), 403);
        abort_unless($certificate->pdf_path && Storage::disk('public')->exists($certificate->pdf_path), 404);
        return response()->download(
            Storage::disk('public')->path($certificate->pdf_path),
            $certificate->certificate_number . '.pdf',
        );
    }

    public function verify(Certificate $certificate): View
    {
        $certificate->load(['user', 'course.instructor']);
        return view('certificates.verify', compact('certificate'));
    }
}
