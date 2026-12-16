<?php

declare(strict_types=1);

use App\Models\Course;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Str;

require dirname(__DIR__).'/vendor/autoload.php';

$app = require_once dirname(__DIR__).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$markdownToHtml = static fn (?string $markdown): string => Str::markdown($markdown ?? '', [
    'html_input' => 'escape',
    'allow_unsafe_links' => false,
]);

$courses = Course::query()
    ->with([
        'category',
        'modules.lessons' => fn ($query) => $query->where('is_free', true)->orderBy('sort_order'),
        'modules.lessons.exercises' => fn ($query) => $query->orderBy('sort_order'),
        'quizzes.questions.options',
        'assignments',
        'projects' => fn ($query) => $query->where('status', 'published'),
    ])
    ->where('status', 'published')
    ->where('is_premium', false)
    ->orderBy('title')
    ->get()
    ->map(static function (Course $course) use ($markdownToHtml): array {
        return [
            'slug' => $course->slug,
            'title' => $course->title,
            'category' => $course->category?->name ?? 'Pemrograman',
            'level' => $course->level,
            'description' => $course->description,
            'modules' => $course->modules
                ->map(static fn ($module): array => [
                    'title' => $module->title,
                    'description' => $module->description,
                    'lessons' => $module->lessons
                        ->map(static fn ($lesson): array => [
                            'slug' => $lesson->slug,
                            'title' => $lesson->title,
                            'durationMinutes' => $lesson->duration_minutes,
                            'contentHtml' => $markdownToHtml($lesson->content),
                            'exercises' => $lesson->exercises
                                ->map(static fn ($exercise): array => [
                                    'title' => $exercise->title,
                                    'description' => $exercise->description,
                                    'instructionsHtml' => $markdownToHtml($exercise->instructions),
                                    'difficulty' => $exercise->difficulty,
                                    'language' => $exercise->language,
                                    'starterCode' => $exercise->starter_code,
                                    'hint' => $exercise->hint,
                                ])
                                ->values()
                                ->all(),
                        ])
                        ->values()
                        ->all(),
                ])
                ->filter(static fn (array $module): bool => $module['lessons'] !== [])
                ->values()
                ->all(),
            'quizzes' => $course->quizzes
                ->sortBy('title')
                ->values()
                ->map(static fn ($quiz): array => [
                    'title' => $quiz->title,
                    'description' => $quiz->description,
                    'type' => $quiz->type,
                    'durationMinutes' => $quiz->duration_minutes,
                    'passingGrade' => $quiz->passing_grade,
                    'questions' => $quiz->questions
                        ->sortBy('id')
                        ->values()
                        ->map(static fn ($question): array => [
                            'text' => $question->question_text,
                            'type' => $question->type,
                            'points' => $question->points,
                            'explanation' => $question->explanation,
                            'options' => $question->options
                                ->sortBy('id')
                                ->values()
                                ->map(static fn ($option): array => [
                                    'text' => $option->option_text,
                                    'correct' => (bool) $option->is_correct,
                                ])
                                ->all(),
                        ])
                        ->all(),
                ])
                ->all(),
            'assignments' => $course->assignments
                ->sortBy('title')
                ->values()
                ->map(static fn ($assignment): array => [
                    'title' => $assignment->title,
                    'descriptionHtml' => $markdownToHtml($assignment->description),
                    'maxScore' => $assignment->max_score,
                ])
                ->all(),
            'projects' => $course->projects
                ->sortBy('title')
                ->values()
                ->map(static fn ($project): array => [
                    'title' => $project->title,
                    'objective' => $project->objective,
                    'descriptionHtml' => $markdownToHtml($project->description),
                    'requirementsHtml' => $markdownToHtml($project->requirements),
                    'instructionsHtml' => $markdownToHtml($project->instructions),
                    'tools' => $project->tools,
                    'rubricHtml' => $markdownToHtml($project->rubric),
                ])
                ->all(),
        ];
    })
    ->values()
    ->all();

$payload = [
    'version' => 1,
    'courses' => $courses,
];

$json = json_encode(
    $payload,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR,
);
$outputPath = dirname(__DIR__).'/static-demo-content.json';

if (file_put_contents($outputPath, $json.PHP_EOL) === false) {
    throw new RuntimeException("Unable to write static course content to {$outputPath}.");
}

$lessonCount = array_sum(array_map(
    static fn (array $course): int => array_sum(array_map(
        static fn (array $module): int => count($module['lessons']),
        $course['modules'],
    )),
    $courses,
));

fwrite(STDOUT, sprintf(
    "Exported %d published free courses and %d free lessons to %s.%s",
    count($courses),
    $lessonCount,
    $outputPath,
    PHP_EOL,
));
