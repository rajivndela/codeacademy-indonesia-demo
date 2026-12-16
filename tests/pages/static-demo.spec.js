import { readFileSync } from 'node:fs';
import { expect, test } from '@playwright/test';

const curriculum = JSON.parse(readFileSync(new URL('../../static-demo-content.json', import.meta.url), 'utf8'));

test.beforeEach(async ({ page }) => {
    await page.goto('/');
    await page.evaluate(() => localStorage.removeItem('codeacademy-static-demo-v1'));
    await page.reload();
});

async function replaceEditorCode(page, code) {
    await expect(page.locator('.monaco-editor')).toBeVisible();
    await page.locator('#code-editor').click();
    await page.keyboard.press('Control+A');
    await page.keyboard.insertText(code);
}

test('loads every free course, lesson, exercise, quiz, assignment, and project', async ({ page }) => {
    const inventory = await page.evaluate(async () => {
        const response = await fetch('./static-demo-content.json');
        const { courses } = await response.json();
        const lessons = courses.flatMap((course) => course.modules.flatMap((module) => module.lessons));
        return {
            courses: courses.length,
            lessons: lessons.length,
            exercises: lessons.reduce((count, lesson) => count + lesson.exercises.length, 0),
            quizzes: courses.reduce((count, course) => count + course.quizzes.length, 0),
            questions: courses.reduce((count, course) =>
                count + course.quizzes.reduce((quizCount, quiz) => quizCount + quiz.questions.length, 0), 0),
            assignments: courses.reduce((count, course) => count + course.assignments.length, 0),
            projects: courses.reduce((count, course) => count + course.projects.length, 0),
        };
    });

    expect(inventory).toEqual({
        courses: 20,
        lessons: 116,
        exercises: 116,
        quizzes: 94,
        questions: 1056,
        assignments: 20,
        projects: 20,
    });
    await page.goto('/#catalog');
    await expect(page.locator('[data-course]')).toHaveCount(20);
    await expect(page.getByText('Menampilkan 20 dari 20 kursus gratis')).toBeVisible();
});

test('opens the student demo without real credentials', async ({ page }) => {
    await expect(page.getByRole('heading', { name: 'Belajar coding. Bangun masa depan.' })).toBeVisible();
    await page.getByRole('link', { name: 'Buka demo siswa' }).click();
    await expect(page.getByRole('heading', { name: 'Selamat datang, Siswa Demo' })).toBeVisible();
    await expect(page.getByText('Tidak ada akun sungguhan', { exact: false }).first()).toBeVisible();
    await expect(page.locator('.stats-grid .stat-value').nth(3)).toHaveText('20');
    await expect(page.getByRole('link', { name: 'Lihat repositori' })).toHaveCount(0);
});

test('filters the catalog and opens the complete course outline', async ({ page }) => {
    await page.goto('/#catalog');
    await page.getByRole('searchbox', { name: 'Cari kursus' }).fill('Python');
    const pythonCourse = page.locator('[data-course="python-programming-pemula"]');
    await expect(pythonCourse).toBeVisible();
    await expect(page.locator('[data-course="html-fundamental-dari-nol"]')).toHaveCount(0);
    await pythonCourse.getByRole('link', { name: 'Buka kursus' }).click();

    await expect(page.getByRole('heading', { name: 'Python Programming - Level Pemula' })).toBeVisible();
    await expect(page.locator('.module-card')).toHaveCount(10);
    await expect(page.getByRole('heading', { name: 'Kuis dan ujian' })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Tugas' })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Proyek akhir', exact: true })).toBeVisible();
    await expect(page.getByText('Perangkat:', { exact: false }).first()).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Rubrik penilaian', exact: true })).toBeVisible();
});

test('saves lesson progress and opens the lesson starter code in the editor', async ({ page }) => {
    await page.goto('/#lesson/html-fundamental-dari-nol/1');
    await expect(page.getByRole('heading', { name: 'Struktur Dokumen HTML', exact: true })).toBeVisible();
    await expect(page.locator('.exercise-card')).toHaveCount(1);
    await page.getByRole('button', { name: 'Tandai selesai' }).click();
    await expect(page.getByRole('button', { name: 'Pelajaran selesai' })).toBeVisible();
    await page.reload();
    await expect(page.getByRole('button', { name: 'Pelajaran selesai' })).toBeVisible();
    await page.goto('/#dashboard');
    await expect(page.getByText('2/10 · 20%')).toBeVisible();

    await page.goto('/#lesson/html-fundamental-dari-nol/1');
    await page.getByRole('button', { name: 'Buka kode awal di editor' }).click();
    await expect(page.locator('#editor-language')).toHaveValue('html');
    await expect(page.locator('#editor-notice')).toContainText('HTML siap');
});

test('grades a quiz and keeps the result in this browser', async ({ page }) => {
    const course = curriculum.courses.find((item) => item.slug === 'html-fundamental-dari-nol');
    const quiz = course.quizzes[0];
    await page.goto(`/#quiz/${course.slug}/0`);
    await expect(page.getByRole('heading', { name: quiz.title })).toBeVisible();

    for (const [index, question] of quiz.questions.entries()) {
        const correctAnswer = question.options.find((option) => option.correct);
        await page.locator('.quiz-question').nth(index).getByLabel(correctAnswer.text).check();
    }

    await page.getByRole('button', { name: 'Kirim jawaban' }).click();
    await expect(page.getByRole('status').filter({ hasText: 'Nilai 100% · Lulus' })).toBeVisible();
    await page.reload();
    await expect(page.getByRole('status').filter({ hasText: 'Nilai 100% · Lulus' })).toBeVisible();
});

test('previews sanitized HTML and applies CSS in the isolated frame', async ({ page }) => {
    const failedAssets = [];
    page.on('response', (response) => {
        if (response.url().includes('/static-demo-assets/') && !response.ok()) {
            failedAssets.push(response.url());
        }
    });
    await page.goto('/#editor');
    await expect(page.locator('.monaco-editor')).toBeVisible();
    expect(failedAssets).toEqual([]);
    await page.locator('#editor-language').selectOption('html');
    await replaceEditorCode(page, '<!doctype html><html lang="id"><head><title>Uji</title></head><body><h1>Pratinjau aman</h1><script>document.body.innerHTML = "tidak aman"</script><button onclick="alert(1)">Klik</button></body></html>');
    await page.getByRole('button', { name: 'Jalankan kode' }).click();

    const preview = page.frameLocator('#preview-frame');
    await expect(preview.getByRole('heading', { name: 'Pratinjau aman' })).toBeVisible();
    await expect(preview.locator('script')).toHaveCount(0);
    await expect(preview.locator('button')).not.toHaveAttribute('onclick', 'alert(1)');

    await page.locator('#editor-language').selectOption('css');
    await replaceEditorCode(page, 'h1 { color: rgb(255, 0, 0); }');
    await page.getByRole('button', { name: 'Jalankan kode' }).click();
    await expect(preview.getByRole('heading', { name: 'Pratinjau CSS' })).toHaveCSS('color', 'rgb(255, 0, 0)');
});

test('hides stale output when HTML or CSS is incomplete or invalid', async ({ page }) => {
    await page.goto('/#editor');
    await expect(page.locator('.monaco-editor')).toBeVisible();
    const preview = page.frameLocator('#preview-frame');

    await page.locator('#editor-language').selectOption('html');
    await replaceEditorCode(page, '<!doctype html><html><body><h1>Hasil valid</h1></body></html>');
    await page.getByRole('button', { name: 'Jalankan kode' }).click();
    await expect(preview.getByRole('heading', { name: 'Hasil valid' })).toBeVisible();

    await replaceEditorCode(page, '<h1>Tag belum ditutup');
    await expect(preview.getByRole('heading')).toHaveCount(0);
    await page.getByRole('button', { name: 'Jalankan kode' }).click();
    await expect(page.locator('#editor-notice')).toContainText('Perbaiki struktur HTML');
    await expect(preview.getByRole('heading')).toHaveCount(0);

    await page.locator('#editor-language').selectOption('css');
    await replaceEditorCode(page, 'h1 { color red; }');
    await page.getByRole('button', { name: 'Jalankan kode' }).click();
    await expect(page.locator('#editor-notice')).toContainText('Perbaiki CSS');
    await expect(preview.getByRole('heading')).toHaveCount(0);
});

test('runs JavaScript in a timed worker and keeps other languages editor-only', async ({ page }) => {
    await page.goto('/#editor');
    await expect(page.locator('.monaco-editor')).toBeVisible();
    await page.locator('#editor-language').selectOption('javascript');
    await replaceEditorCode(page, "console.log('sandbox jalan');");
    await page.getByRole('button', { name: 'Jalankan kode' }).click();
    await expect(page.locator('#runner-output')).toContainText('sandbox jalan');

    await replaceEditorCode(page, 'while (true) {}');
    await page.getByRole('button', { name: 'Jalankan kode' }).click();
    await expect(page.locator('#runner-output')).toContainText('Eksekusi dihentikan setelah batas 2.5 detik.');

    await page.locator('#editor-language').selectOption('python');
    await expect(page.getByRole('button', { name: 'Jalankan kode' })).toBeDisabled();
    await expect(page.locator('#editor-notice')).toContainText('Python hanya dapat diedit');
});
