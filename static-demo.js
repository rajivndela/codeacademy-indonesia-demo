import { validateHtmlStructure } from './resources/js/html-validation.js';

const STORAGE_KEY = 'codeacademy-static-demo-v1';
const INITIAL_STATE = {
    completedLessons: ['html-fundamental-dari-nol:0'],
    quizResults: {},
    editorDrafts: {},
    activeLanguage: 'html',
};
const LANGUAGES = {
    html: { label: 'HTML', extension: 'html', example: '<!doctype html>\n<html lang="id">\n<head>\n  <meta charset="utf-8">\n  <title>Belajar HTML</title>\n</head>\n<body>\n  <main>\n    <h1>Halo Dunia</h1>\n    <p>Belajar HTML bersama CodeAcademy.</p>\n  </main>\n</body>\n</html>' },
    css: { label: 'CSS', extension: 'css', example: ':root {\n  font-family: system-ui, sans-serif;\n  color: #17351f;\n}\n\nbody {\n  margin: 0;\n  padding: 2rem;\n  background: #f0fff2;\n}\n\nh1 {\n  color: #247a27;\n}' },
    javascript: { label: 'JavaScript', extension: 'js', example: "function main() {\n  const courses = ['HTML', 'CSS', 'JavaScript'];\n  console.log('Belajar coding bersama Siswa Demo');\n  courses.forEach((course, index) => {\n    console.log(`${index + 1}. ${course}`);\n  });\n}\n\nmain();" },
    php: { label: 'PHP', extension: 'php', example: "<?php\ndeclare(strict_types=1);\n\nfunction main(): void\n{\n    $message = 'Halo dari PHP';\n    echo $message . PHP_EOL;\n}\n\nmain();" },
    python: { label: 'Python', extension: 'py', example: 'def main() -> None:\n    courses = ["HTML", "CSS", "Python"]\n    for index, course in enumerate(courses, start=1):\n        print(f"{index}. {course}")\n\n\nif __name__ == "__main__":\n    main()' },
    typescript: { label: 'TypeScript', extension: 'ts', example: "interface Lesson {\n  title: string;\n  durationMinutes: number;\n}\n\nfunction describeLesson(lesson: Lesson): string {\n  return `${lesson.title} · ${lesson.durationMinutes} menit`;\n}\n\nconsole.log(describeLesson({ title: 'Belajar TypeScript', durationMinutes: 30 }));" },
    sql: { label: 'SQL (MySQL)', extension: 'sql', example: "CREATE TABLE lessons (\n  id INT PRIMARY KEY AUTO_INCREMENT,\n  title VARCHAR(100) NOT NULL\n);\n\nINSERT INTO lessons (title) VALUES ('Belajar SQL');\nSELECT id, title FROM lessons ORDER BY id;" },
    bash: { label: 'Bash', extension: 'sh', monacoLanguage: 'shell', example: "#!/usr/bin/env bash\nset -euo pipefail\n\nstudent='Siswa Demo'\ncourses=('HTML' 'CSS' 'JavaScript')\nprintf 'Halo, %s!\\n' \"$student\"\nfor course in \"${courses[@]}\"; do\n  printf 'Materi: %s\\n' \"$course\"\ndone" },
    dart: { label: 'Dart', extension: 'dart', example: "void main() {\n  final student = 'Siswa Demo';\n  final courses = ['Dart', 'Flutter'];\n\n  print('Halo, $student!');\n  for (final course in courses) {\n    print('Materi: $course');\n  }\n}" },
};
const RUNNABLE_LANGUAGES = new Set(['html', 'css', 'javascript']);
const RUN_TIMEOUT_MS = 2500;

function readState() {
    const saved = localStorage.getItem(STORAGE_KEY);
    if (!saved) return structuredClone(INITIAL_STATE);

    try {
        const parsed = JSON.parse(saved);
        const drafts = parsed.editorDrafts && typeof parsed.editorDrafts === 'object'
            ? Object.fromEntries(Object.entries(parsed.editorDrafts).filter(([key, value]) =>
                Object.hasOwn(LANGUAGES, key) && typeof value === 'string'))
            : {};
        return {
            completedLessons: Array.isArray(parsed.completedLessons)
                ? parsed.completedLessons.filter((item) => typeof item === 'string')
                : [...INITIAL_STATE.completedLessons],
            quizResults: parsed.quizResults && typeof parsed.quizResults === 'object' ? parsed.quizResults : {},
            editorDrafts: drafts,
            activeLanguage: Object.hasOwn(LANGUAGES, parsed.activeLanguage) ? parsed.activeLanguage : 'html',
        };
    } catch (error) {
        console.error('Data progres demo tidak dapat dibaca; progres awal digunakan.', error);
        return structuredClone(INITIAL_STATE);
    }
}

let state = readState();
let courses = [];
let monaco = null;
let monacoLoadPromise = null;
let editorInstance = null;
let editorModels = new Map();
let editorMarkersSubscription = null;
let editorSaveTimer = null;
let activeWorker = null;
let activeWorkerUrl = null;
let workerTimeout = null;

function saveState() {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    })[character]);
}

function courseLessons(course) {
    return course.modules.flatMap((module) =>
        module.lessons.map((lesson) => ({ ...lesson, moduleTitle: module.title })),
    );
}

function courseProgress(course) {
    const lessons = courseLessons(course);
    const completed = lessons.filter((_, index) =>
        state.completedLessons.includes(`${course.slug}:${index}`),
    ).length;
    return {
        completed,
        total: lessons.length,
        percent: lessons.length ? Math.round(completed / lessons.length * 100) : 0,
    };
}

function nextLessonIndex(course) {
    const lessons = courseLessons(course);
    const index = lessons.findIndex((_, lessonIndex) =>
        !state.completedLessons.includes(`${course.slug}:${lessonIndex}`),
    );
    return index === -1 ? Math.max(0, lessons.length - 1) : index;
}

function progressMarkup(course) {
    const progress = courseProgress(course);
    return `<div class="progress-wrap" aria-label="Progres ${progress.percent}%">
        <span class="progress-track"><span class="progress-fill" style="width:${progress.percent}%"></span></span>
        <span>${progress.completed}/${progress.total} · ${progress.percent}%</span>
    </div>`;
}

function courseCard(course) {
    const progress = courseProgress(course);
    const lessonCount = courseLessons(course).length;
    return `<article class="course-card" data-course="${escapeHtml(course.slug)}">
        <div class="card-top">
            <span class="status-pill free">Gratis</span>
            <span class="level">${escapeHtml(course.level)}</span>
        </div>
        <p class="tag">${escapeHtml(course.category)}</p>
        <h3>${escapeHtml(course.title)}</h3>
        <p>${escapeHtml(course.description)}</p>
        <div class="course-facts">${lessonCount} pelajaran · ${course.quizzes.length} kuis</div>
        ${progressMarkup(course)}
        <div class="card-actions"><a class="button button-small button-quiet" href="#course/${encodeURIComponent(course.slug)}">Buka kursus</a></div>
    </article>`;
}

function shell(content, activeView) {
    const nav = [
        ['dashboard', '⌂', 'Dashboard'],
        ['catalog', '▦', 'Katalog'],
        ['editor', '</>', 'Code Editor'],
        ['certificates', '✦', 'Sertifikat'],
        ['premium', '＋', 'Premium'],
    ];

    return `<div class="shell">
        <aside class="sidebar">
            <div class="sidebar-top">
                <a class="brand" href="#dashboard"><span class="brand-mark">&lt;/&gt;</span><span>CodeAcademy<br>Indonesia</span></a>
                <span class="demo-label">DEMO SISWA</span>
            </div>
            <nav class="nav-list" aria-label="Navigasi demo siswa">
                ${nav.map(([view, icon, label]) => `<a class="nav-item ${activeView === view ? 'is-active' : ''}" href="#${view}" ${activeView === view ? 'aria-current="page"' : ''}>
                    <span class="nav-icon" aria-hidden="true">${icon}</span>${label}
                </a>`).join('')}
            </nav>
            <div class="sidebar-bottom">
                <p>Simulasi statis · Tidak ada akun sungguhan</p>
                <button class="button button-small" type="button" data-action="reset">Reset progres demo</button>
            </div>
        </aside>
        <div class="main-area">
            <header class="topbar">
                <p class="topbar-title">Ruang belajar</p>
                <div class="student-chip"><span class="avatar" aria-hidden="true">S</span><span class="student-name">Siswa Demo</span><span class="demo-label">Pratinjau</span></div>
            </header>
            <main class="content" id="main-content">${content}</main>
            <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
        </div>
    </div>`;
}

function dashboardPage() {
    const activeCourses = courses.filter((course) => courseProgress(course).completed > 0);
    const completedLessons = state.completedLessons.length;
    const completedQuizzes = Object.keys(state.quizResults).length;
    const recommendations = courses.filter((course) => courseProgress(course).completed === 0).slice(0, 3);
    return `<section class="welcome-row">
        <div><p class="tag">Ruang belajarmu</p><h1>Selamat datang, Siswa Demo</h1><p class="muted">Lanjutkan belajar dengan langkah kecil hari ini.</p></div>
        <a class="button button-primary" href="#catalog">Jelajahi kursus <span aria-hidden="true">→</span></a>
    </section>
    <section class="grid stats-grid" aria-label="Ringkasan progres">
        <article class="stat"><span class="stat-label">Kursus dipelajari</span><strong class="stat-value">${activeCourses.length}</strong></article>
        <article class="stat"><span class="stat-label">Pelajaran selesai</span><strong class="stat-value">${completedLessons}</strong></article>
        <article class="stat"><span class="stat-label">Kuis dicoba</span><strong class="stat-value">${completedQuizzes}</strong></article>
        <article class="stat"><span class="stat-label">Kursus gratis</span><strong class="stat-value">${courses.length}</strong></article>
    </section>
    <section>
        <div class="section-heading"><div><p class="tag">Lanjutkan progres</p><h2>Kursus saya</h2></div><a href="#catalog">Lihat katalog →</a></div>
        <div class="grid course-grid">${activeCourses.map(courseCard).join('') || '<div class="empty-state">Pilih kursus gratis dari katalog untuk mulai belajar.</div>'}</div>
    </section>
    <section>
        <div class="section-heading"><div><p class="tag">Rekomendasi</p><h2>Jelajahi materi gratis</h2></div></div>
        <div class="grid course-grid">${recommendations.map(courseCard).join('')}</div>
    </section>
    <p class="footer-note">Progres dan draft editor disimpan di browser ini saja; tidak ada sinkronisasi ke server.</p>`;
}

function catalogPage() {
    const categories = [...new Set(courses.map((course) => course.category))].sort((a, b) => a.localeCompare(b, 'id'));
    return `<section class="page-intro">
        <p class="tag">Katalog belajar · ${courses.length} kursus gratis</p><h1 class="page-title">Temukan kursus berikutnya.</h1>
        <p>Semua materi gratis yang tersedia pada kurikulum demo, termasuk pelajaran, latihan, kuis, dan tugas.</p>
    </section>
    <div class="search-row">
        <label class="search-control"><span class="visually-hidden">Cari kursus</span><input id="course-search" class="search-input" type="search" placeholder="Cari HTML, JavaScript, Python..." aria-label="Cari kursus"></label>
        <label class="search-control"><span class="visually-hidden">Kategori kursus</span><select id="course-category" class="search-input" aria-label="Kategori kursus"><option value="">Semua kategori</option>${categories.map((category) => `<option value="${escapeHtml(category)}">${escapeHtml(category)}</option>`).join('')}</select></label>
    </div>
    <p id="course-count" class="muted small"></p>
    <div id="course-results" class="grid course-grid">${courses.map(courseCard).join('')}</div>`;
}

function quizResultMarkup(quiz, result) {
    if (!result) return '';
    const passed = result.score >= quiz.passingGrade;
    const answers = result.answers ?? [];
    return `<div class="notice ${passed ? 'notice-success' : ''}" role="status">
        Nilai ${result.score}% · ${passed ? 'Lulus' : 'Belum mencapai nilai kelulusan'} (minimal ${quiz.passingGrade}%)
    </div>
    <div class="quiz-review">${quiz.questions.map((question, index) => {
        const selected = Number(answers[index]);
        const correct = question.options.find((option) => option.correct);
        const correctIndex = question.options.findIndex((option) => option.correct);
        const isCorrect = selected === correctIndex;
        return `<article class="quiz-feedback ${isCorrect ? 'is-correct' : 'is-incorrect'}">
            <strong>${index + 1}. ${escapeHtml(question.text)}</strong>
            <p>${isCorrect ? 'Jawaban benar.' : `Jawaban benar: ${escapeHtml(correct?.text ?? 'Tidak tersedia')}`}</p>
            ${question.explanation ? `<p class="muted">${escapeHtml(question.explanation)}</p>` : ''}
        </article>`;
    }).join('')}</div>`;
}

function coursePage(slug) {
    const course = courses.find((item) => item.slug === slug);
    if (!course) return notFoundPage();
    let lessonIndex = 0;
    const modules = course.modules.map((module, moduleIndex) => {
        const lessons = module.lessons.map((lesson) => {
            const currentIndex = lessonIndex++;
            const done = state.completedLessons.includes(`${course.slug}:${currentIndex}`);
            return `<div class="lesson-row">
                <div><strong>${done ? '✓ ' : `${currentIndex + 1}. `}${escapeHtml(lesson.title)}</strong><span class="muted small">${escapeHtml(module.title)} · ${lesson.durationMinutes} menit</span></div>
                <a href="#lesson/${encodeURIComponent(course.slug)}/${currentIndex}">${done ? 'Ulangi' : 'Mulai'} →</a>
            </div>`;
        }).join('');
        return `<details class="module-card" ${moduleIndex === 0 ? 'open' : ''}>
            <summary><span><strong>${escapeHtml(module.title)}</strong><small>${escapeHtml(module.description)}</small></span><span>${module.lessons.length} pelajaran</span></summary>
            <div class="lesson-list">${lessons}</div>
        </details>`;
    }).join('');
    const quizzes = course.quizzes.map((quiz, index) => {
        const result = state.quizResults[`${course.slug}:${index}`];
        return `<div class="lesson-row">
            <div><strong>${escapeHtml(quiz.title)}</strong><span class="muted small">${quiz.questions.length} soal · ${quiz.type === 'exam' ? 'Ujian akhir' : 'Kuis'}</span></div>
            <a href="#quiz/${encodeURIComponent(course.slug)}/${index}">${result ? `Nilai ${result.score}%` : 'Mulai'} →</a>
        </div>`;
    }).join('');
    const assignments = course.assignments.map((assignment) => `<article class="assignment-card">
        <h3>${escapeHtml(assignment.title)}</h3><div class="rich-content">${assignment.descriptionHtml}</div>
        <p class="muted small">Nilai maksimal: ${assignment.maxScore} · Pengumpulan berkas tidak tersedia di demo statis.</p>
    </article>`).join('');
    const projects = (course.projects ?? []).map((project) => `<article class="assignment-card">
        <h3>${escapeHtml(project.title)}</h3><p>${escapeHtml(project.objective)}</p>
        <div class="rich-content">${project.descriptionHtml}${project.requirementsHtml}${project.instructionsHtml}</div>
        ${project.tools ? `<p><strong>Perangkat:</strong> ${escapeHtml(project.tools)}</p>` : ''}
        ${project.rubricHtml ? `<div class="rich-content"><h4>Rubrik penilaian</h4>${project.rubricHtml}</div>` : ''}
        <p class="muted small">Proyek hanya ditampilkan sebagai materi; pengumpulan tidak tersedia.</p>
    </article>`).join('');

    return `<section class="page-intro">
        <a class="small" href="#catalog">← Kembali ke katalog</a>
        <p class="tag" style="margin-top:1.3rem">${escapeHtml(course.category)} · ${escapeHtml(course.level)} · Gratis</p>
        <h1 class="page-title">${escapeHtml(course.title)}</h1><p>${escapeHtml(course.description)}</p>
        ${progressMarkup(course)}
    </section>
    <section class="panel"><div class="section-heading" style="margin-top:0"><div><p class="tag">Rencana belajar</p><h2>Materi kursus</h2></div>
        <a class="button button-small button-primary" href="#lesson/${encodeURIComponent(course.slug)}/${nextLessonIndex(course)}">Lanjutkan belajar</a>
    </div><div class="module-list">${modules}</div></section>
    <section class="panel content-section"><div class="section-heading"><div><p class="tag">Evaluasi pemahaman</p><h2>Kuis dan ujian</h2></div><span class="muted small">${course.quizzes.length} tersedia</span></div>
        <div class="lesson-list">${quizzes || '<div class="empty-state">Belum ada kuis.</div>'}</div>
    </section>
    ${assignments ? `<section class="panel content-section"><div class="section-heading"><div><p class="tag">Latihan mandiri</p><h2>Tugas</h2></div></div>${assignments}</section>` : ''}
    ${projects ? `<section class="panel content-section"><div class="section-heading"><div><p class="tag">Proyek</p><h2>Proyek akhir</h2></div></div>${projects}</section>` : ''}`;
}

function lessonPage(slug, requestedIndex) {
    const course = courses.find((item) => item.slug === slug);
    if (!course) return notFoundPage();
    const lessons = courseLessons(course);
    const index = Number.parseInt(requestedIndex, 10);
    if (!Number.isInteger(index) || index < 0 || index >= lessons.length) return notFoundPage();
    const lesson = lessons[index];
    const key = `${course.slug}:${index}`;
    const isComplete = state.completedLessons.includes(key);
    const next = index + 1;
    const exercises = lesson.exercises.map((exercise) => `<article class="exercise-card">
        <div class="card-top"><h3>${escapeHtml(exercise.title)}</h3><span class="status-pill">${escapeHtml(exercise.language.toUpperCase())} · ${escapeHtml(exercise.difficulty)}</span></div>
        <p>${escapeHtml(exercise.description)}</p><div class="rich-content">${exercise.instructionsHtml}</div>
        <details class="code-details"><summary>Lihat kode awal</summary><pre><code>${escapeHtml(exercise.starterCode)}</code></pre></details>
        ${exercise.hint ? `<details class="code-details"><summary>Petunjuk</summary><p>${escapeHtml(exercise.hint)}</p></details>` : ''}
        <button class="button button-small button-quiet" type="button" data-action="edit-exercise" data-language="${escapeHtml(exercise.language)}" data-code="${escapeHtml(exercise.starterCode)}">Buka kode awal di editor</button>
    </article>`).join('');

    return `<section class="page-intro">
        <a class="small" href="#course/${encodeURIComponent(course.slug)}">← ${escapeHtml(course.title)}</a>
        <p class="tag" style="margin-top:1.3rem">${escapeHtml(lesson.moduleTitle)} · Pelajaran ${index + 1} dari ${lessons.length}</p>
        <h1 class="page-title">${escapeHtml(lesson.title)}</h1><p class="muted">${lesson.durationMinutes} menit</p>
        ${progressMarkup(course)}
    </section>
    <article class="panel lesson-body">
        <div class="rich-content lesson-content">${lesson.contentHtml}</div>
        ${exercises ? `<section class="content-section"><div class="section-heading"><div><p class="tag">Praktik</p><h2>Latihan praktik</h2></div></div>${exercises}</section>` : ''}
        <div class="card-actions" style="margin-top:1.5rem">
            <button class="button ${isComplete ? '' : 'button-primary'}" type="button" data-action="complete-lesson" data-course="${escapeHtml(course.slug)}" data-lesson="${index}">${isComplete ? 'Pelajaran selesai ✓' : 'Tandai selesai'}</button>
            ${next < lessons.length ? `<a class="button button-quiet" href="#lesson/${encodeURIComponent(course.slug)}/${next}">Pelajaran berikutnya →</a>` : `<a class="button button-quiet" href="#course/${encodeURIComponent(course.slug)}">Kembali ke kursus →</a>`}
        </div>
    </article>`;
}

function quizPage(slug, requestedIndex) {
    const course = courses.find((item) => item.slug === slug);
    const index = Number.parseInt(requestedIndex, 10);
    if (!course || !Number.isInteger(index) || index < 0 || index >= course.quizzes.length) return notFoundPage();
    const quiz = course.quizzes[index];
    const result = state.quizResults[`${course.slug}:${index}`];
    const questions = quiz.questions.map((question, questionIndex) => `<fieldset class="quiz-question" ${result ? 'disabled' : ''}>
        <legend>${questionIndex + 1}. ${escapeHtml(question.text)} <span class="muted">(${question.points} poin)</span></legend>
        <div class="quiz-options">${question.options.map((option, optionIndex) => `<label>
            <input type="radio" name="question-${questionIndex}" value="${optionIndex}" ${result?.answers?.[questionIndex] === optionIndex ? 'checked' : ''}>
            <span>${escapeHtml(option.text)}</span>
        </label>`).join('')}</div>
    </fieldset>`).join('');

    return `<section class="page-intro">
        <a class="small" href="#course/${encodeURIComponent(course.slug)}">← ${escapeHtml(course.title)}</a>
        <p class="tag" style="margin-top:1.3rem">${quiz.type === 'exam' ? 'Ujian akhir' : 'Kuis'} · ${quiz.questions.length} soal</p>
        <h1 class="page-title">${escapeHtml(quiz.title)}</h1>
        <p>${escapeHtml(quiz.description || 'Jawab pertanyaan untuk memeriksa pemahamanmu.')}</p>
    </section>
    <section class="panel">
        <p class="muted small">Nilai kelulusan ${quiz.passingGrade}%${quiz.durationMinutes ? ` · ${quiz.durationMinutes} menit` : ''}. Jawaban dan nilai hanya disimpan di browser ini.</p>
        ${result ? quizResultMarkup(quiz, result) : ''}
        <form id="quiz-form" data-course="${escapeHtml(course.slug)}" data-quiz-index="${index}" ${result ? 'hidden' : ''}>
            ${questions}
            <button class="button button-primary" type="submit">Kirim jawaban</button>
        </form>
        ${result ? '<button class="button button-small" type="button" data-action="retry-quiz">Coba lagi</button>' : ''}
    </section>`;
}

function editorPage() {
    const languageOptions = Object.entries(LANGUAGES).map(([id, language]) =>
        `<option value="${id}">${language.label}${RUNNABLE_LANGUAGES.has(id) ? '' : ' · editor saja'}</option>`,
    ).join('');
    return `<section class="page-intro">
        <p class="tag">Ruang praktik</p><h1 class="page-title">Code Editor</h1>
        <p>Editor memakai Monaco. HTML dan CSS tampil di pratinjau terisolasi; JavaScript berjalan di Web Worker terpisah dengan batas waktu. PHP, Python, TypeScript, SQL, Bash, dan Dart hanya dapat diedit.</p>
        <div class="notice">Kode tidak dikirim ke server. Editor tidak menyediakan akses jaringan, sistem berkas, database, atau backend. Jangan masukkan data pribadi.</div>
    </section>
    <section class="editor-panel" aria-label="Code editor">
        <div class="editor-toolbar editor-main-toolbar">
            <label class="language-control" for="editor-language">Bahasa
                <select id="editor-language" class="search-input">${languageOptions}</select>
            </label>
            <div class="editor-actions">
                <button class="button button-small button-primary" type="button" data-action="run-code" disabled>Jalankan kode</button>
                <button class="button button-small" type="button" data-action="reset-code">Reset</button>
                <button class="button button-small" type="button" data-action="copy-code">Salin</button>
                <button class="button button-small" type="button" data-action="download-code">Unduh</button>
            </div>
        </div>
        <div id="code-editor" class="monaco-container" aria-label="Editor kode"></div>
        <div class="editor-status-row"><p id="editor-notice" class="muted small" role="status" aria-live="polite">Memuat Monaco Editor…</p><p id="editor-diagnostic" class="editor-diagnostic small" role="status" aria-live="polite">Belum ada diagnostik.</p></div>
    </section>
    <div class="editor-grid">
        <section class="editor-panel" aria-label="Pratinjau HTML dan CSS">
            <div class="editor-toolbar"><strong>Pratinjau HTML/CSS</strong><span class="small">Script dinonaktifkan</span></div>
            <iframe id="preview-frame" class="preview-frame" title="Pratinjau HTML dan CSS" sandbox=""></iframe>
        </section>
        <section class="editor-panel" aria-label="Output JavaScript">
            <div class="editor-toolbar"><strong>Output Console JavaScript</strong><button class="button button-small" type="button" data-action="clear-output">Bersihkan</button></div>
            <pre id="runner-output" class="runner-output" aria-live="polite">Output JavaScript akan muncul di sini.</pre>
        </section>
    </div>`;
}

function certificatesPage() {
    return `<section class="page-intro"><p class="tag">Pencapaian</p><h1 class="page-title">Sertifikat</h1><p>Bagian ini hanya pratinjau; demo statis tidak menerbitkan sertifikat resmi.</p></section>
        <div class="certificate-sample"><p class="tag">CodeAcademy Indonesia · Contoh</p><h2>Sertifikat belajar</h2><p class="muted">Siswa Demo</p><p>Sertifikat resmi memerlukan akun pada aplikasi dengan backend.</p><span class="status-pill">Pratinjau saja</span></div>`;
}

function premiumPage() {
    return `<section class="page-intro"><p class="tag">Paket belajar</p><h1 class="page-title">Materi Gratis</h1><p>Katalog demo ini hanya memuat materi gratis. Kursus Premium dan pembayaran tidak tersedia di versi statis.</p></section>
        <div class="grid stats-grid"><article class="stat"><span class="stat-label">Kursus gratis</span><strong class="stat-value">${courses.length}</strong></article>
        <article class="stat"><span class="stat-label">Pelajaran</span><strong class="stat-value">${courses.reduce((count, course) => count + courseLessons(course).length, 0)}</strong></article></div>
        <a class="button button-primary" href="#catalog">Jelajahi katalog gratis</a>`;
}

function notFoundPage() {
    return `<section class="empty-state"><h1>Halaman demo tidak ditemukan</h1><a href="#dashboard">Kembali ke dashboard</a></section>`;
}

function currentRoute() {
    return location.hash.replace(/^#\/?/, '').split('/').filter(Boolean).map((part) => decodeURIComponent(part));
}

function disposeEditor() {
    if (editorSaveTimer) window.clearTimeout(editorSaveTimer);
    stopActiveWorker();
    editorMarkersSubscription?.dispose();
    editorMarkersSubscription = null;
    editorInstance?.dispose();
    editorInstance = null;
    for (const model of editorModels.values()) model.dispose();
    editorModels = new Map();
}

function loadMonaco() {
    if (!monacoLoadPromise) {
        monacoLoadPromise = Promise.all([
            import('./node_modules/monaco-editor/esm/vs/editor/editor.api.js'),
            import('./node_modules/monaco-editor/esm/vs/languages/definitions/html/register.js'),
            import('./node_modules/monaco-editor/esm/vs/languages/definitions/css/register.js'),
            import('./node_modules/monaco-editor/esm/vs/languages/definitions/javascript/register.js'),
            import('./node_modules/monaco-editor/esm/vs/languages/definitions/typescript/register.js'),
            import('./node_modules/monaco-editor/esm/vs/languages/definitions/php/register.js'),
            import('./node_modules/monaco-editor/esm/vs/languages/definitions/python/register.js'),
            import('./node_modules/monaco-editor/esm/vs/languages/definitions/sql/register.js'),
            import('./node_modules/monaco-editor/esm/vs/languages/definitions/shell/register.js'),
            import('./node_modules/monaco-editor/esm/vs/languages/definitions/dart/register.js'),
        ])
            .then(([api]) => {
                monaco = api;
                return api;
            })
            .catch((error) => {
                monacoLoadPromise = null;
                throw error;
            });
    }

    return monacoLoadPromise;
}

function render() {
    const [view = 'home', first, second] = currentRoute();
    disposeEditor();
    if (view === 'home') {
        document.querySelector('#app').innerHTML = `<main class="landing">
            <p class="eyebrow">Demo publik · tanpa akun sungguhan</p>
            <h1>Belajar coding.<br><span>Bangun masa depan.</span></h1>
            <p class="lead">Jelajahi semua ${courses.length} kursus gratis, materi lengkap, kuis, latihan, dan editor kode mandiri.</p>
            <a class="button button-primary" href="#dashboard">Buka demo siswa</a>
            <p class="fine-print">Simulasi statis untuk satu profil siswa. Tanpa password; progres hanya tersimpan di browser ini.</p>
        </main>`;
        return;
    }

    const pageForView = {
        dashboard: () => dashboardPage(),
        catalog: () => catalogPage(),
        course: () => coursePage(first),
        lesson: () => lessonPage(first, second),
        quiz: () => quizPage(first, second),
        editor: () => editorPage(),
        certificates: () => certificatesPage(),
        premium: () => premiumPage(),
    };
    const activeView = ['course', 'lesson', 'quiz'].includes(view) ? 'catalog' : view;
    const content = (pageForView[view] ?? notFoundPage)();
    document.querySelector('#app').innerHTML = shell(content, activeView);
    bindInteractions(view);
}

function notify(message) {
    const toast = document.querySelector('#toast');
    if (!toast) return;
    toast.textContent = message;
    toast.hidden = false;
    window.clearTimeout(notify.timeout);
    notify.timeout = window.setTimeout(() => { toast.hidden = true; }, 2800);
}

function saveEditorDraft(language) {
    if (!editorInstance || !LANGUAGES[language]) return;
    state.editorDrafts[language] = editorInstance.getValue();
    state.activeLanguage = language;
    saveState();
}

function updateEditorDiagnostics() {
    const output = document.querySelector('#editor-diagnostic');
    const model = editorInstance?.getModel();
    if (!output || !model || !monaco) return;
    const error = monaco.editor.getModelMarkers({ resource: model.uri })
        .filter((marker) => marker.severity === monaco.MarkerSeverity.Error)
        .sort((left, right) => left.startLineNumber - right.startLineNumber)[0];
    output.textContent = error
        ? `Baris ${error.startLineNumber}, kolom ${error.startColumn}: ${error.message}`
        : 'Pemeriksaan sintaks editor tidak tersedia pada demo statis.';
}

function htmlCssPreviewDocument(html, css = '') {
    const parsed = new DOMParser().parseFromString(html, 'text/html');
    const styles = [...parsed.querySelectorAll('style')].map((style) => style.textContent);
    parsed.querySelectorAll('script, iframe, object, embed, form, base, meta, link, svg, math').forEach((node) => node.remove());
    parsed.querySelectorAll('*').forEach((element) => {
        for (const attribute of [...element.attributes]) {
            const name = attribute.name.toLowerCase();
            const value = attribute.value.trim().toLowerCase();
            if (name.startsWith('on') || ['srcdoc', 'formaction', 'action', 'srcset'].includes(name)) {
                element.removeAttribute(attribute.name);
            } else if (['src', 'href', 'xlink:href'].includes(name)
                && !(name === 'href' && value.startsWith('#'))
                && !value.startsWith('data:image/')) {
                element.removeAttribute(attribute.name);
            }
        }
    });

    const safeStyles = [...styles, css]
        .map((style) => style.replace(/<\/style/gi, '<\\/style'))
        .join('\n');
    const policy = "default-src 'none'; script-src 'none'; style-src 'unsafe-inline'; img-src data:; font-src data:; connect-src 'none'; object-src 'none'; frame-src 'none'; form-action 'none'; base-uri 'none'";
    const body = parsed.body.innerHTML || '<main><h1>Pratinjau HTML/CSS</h1><p>Tulis HTML untuk melihat hasilnya.</p></main>';
    return `<!doctype html><html lang="id"><head><meta charset="utf-8"><meta http-equiv="Content-Security-Policy" content="${policy}"><style>body{font-family:system-ui,sans-serif;padding:1rem}${safeStyles}</style></head><body>${body}</body></html>`;
}

function validateCssStructure(source) {
    const stack = [];
    const matchingClose = { '(': ')', '[': ']', '{': '}' };
    let quote = '';
    let quoteStart = -1;
    let escaped = false;
    let inComment = false;
    let commentStart = -1;
    let hasRuleBlock = false;

    for (let index = 0; index < source.length; index += 1) {
        const character = source[index];
        const nextCharacter = source[index + 1];

        if (inComment) {
            if (character === '*' && nextCharacter === '/') {
                inComment = false;
                index += 1;
            }
            continue;
        }
        if (quote) {
            if (escaped) escaped = false;
            else if (character === '\\') escaped = true;
            else if (character === quote) quote = '';
            continue;
        }
        if (character === '/' && nextCharacter === '*') {
            inComment = true;
            commentStart = index;
            index += 1;
            continue;
        }
        if (character === '"' || character === "'") {
            quote = character;
            quoteStart = index;
            continue;
        }
        if (Object.hasOwn(matchingClose, character)) {
            if (character === '{' && !stack.some(({ character: open }) => open === '(' || open === '[')) {
                hasRuleBlock = true;
            }
            stack.push({ character, index });
            continue;
        }
        if (character === ')' || character === ']' || character === '}') {
            const opening = stack.pop();
            if (!opening || matchingClose[opening.character] !== character) {
                return {
                    message: `Tanda penutup ${character} tidak memiliki pasangan yang cocok.`,
                    line: source.slice(0, index).split(/\r\n|\r|\n/).length,
                };
            }
        }
    }

    if (inComment) {
        return {
            message: 'Komentar CSS belum ditutup dengan */.',
            line: source.slice(0, commentStart).split(/\r\n|\r|\n/).length,
        };
    }
    if (quote) {
        return {
            message: 'String CSS belum ditutup.',
            line: source.slice(0, quoteStart).split(/\r\n|\r|\n/).length,
        };
    }
    if (stack.length) {
        const opening = stack.at(-1);
        return {
            message: `Blok CSS belum lengkap; tambahkan ${matchingClose[opening.character]}.`,
            line: source.slice(0, opening.index).split(/\r\n|\r|\n/).length,
        };
    }
    if (!hasRuleBlock) {
        return { message: 'Tulis setidaknya satu aturan CSS lengkap sebelum melihat pratinjau.', line: 1 };
    }

    const stylesheet = new CSSStyleSheet();
    try {
        stylesheet.replaceSync(source);
    } catch (error) {
        return { message: `CSS tidak dapat diproses: ${error.message}`, line: 1 };
    }

    const styleRules = [];
    const collectStyleRules = (rules) => {
        for (const rule of rules) {
            if (rule.type === CSSRule.STYLE_RULE) styleRules.push(rule);
            if (rule.cssRules) collectStyleRules(rule.cssRules);
        }
    };
    collectStyleRules(stylesheet.cssRules);

    if (!styleRules.length || styleRules.some((rule) => rule.style.length === 0)) {
        return { message: 'CSS harus memiliki aturan dengan deklarasi properti yang valid.', line: 1 };
    }

    return null;
}

function clearPreview(preview = document.querySelector('#preview-frame')) {
    if (preview) preview.srcdoc = '';
}

function appendOutput(text) {
    const output = document.querySelector('#runner-output');
    if (!output) return;
    const current = output.dataset.hasOutput === 'true' ? output.textContent : '';
    output.textContent = `${current}${current ? '\n' : ''}${String(text).slice(0, 3000)}`.slice(0, 8000);
    output.dataset.hasOutput = 'true';
}

function stopActiveWorker() {
    if (workerTimeout) window.clearTimeout(workerTimeout);
    workerTimeout = null;
    activeWorker?.terminate();
    activeWorker = null;
    if (activeWorkerUrl) URL.revokeObjectURL(activeWorkerUrl);
    activeWorkerUrl = null;
}

function runJavaScript(source) {
    stopActiveWorker();
    const safeSource = source.slice(0, 20000);
    const wrapper = `
        const send = (type, message) => self.postMessage({ type, message: String(message).slice(0, 3000) });
        const serialize = (value) => {
            if (typeof value === 'string') return value;
            try { return JSON.stringify(value); } catch { return String(value); }
        };
        const demoConsole = Object.freeze({
            log: (...args) => send('log', args.map(serialize).join(' ')),
            info: (...args) => send('log', args.map(serialize).join(' ')),
            warn: (...args) => send('log', 'Peringatan: ' + args.map(serialize).join(' ')),
            error: (...args) => send('error', args.map(serialize).join(' ')),
        });
        self.fetch = undefined;
        self.XMLHttpRequest = undefined;
        self.WebSocket = undefined;
        self.EventSource = undefined;
        self.importScripts = undefined;
        self.Worker = undefined;
        self.SharedWorker = undefined;
        try {
            (function (console) {
                ${safeSource}
            })(demoConsole);
        } catch (error) {
            send('error', error && error.message ? error.message : error);
        }
        self.postMessage({ type: 'done' });
    `;

    const blob = new Blob([wrapper], { type: 'text/javascript' });
    activeWorkerUrl = URL.createObjectURL(blob);
    activeWorker = new Worker(activeWorkerUrl);
    const output = document.querySelector('#runner-output');
    output.textContent = 'Menjalankan JavaScript di Worker terisolasi…';
    output.dataset.hasOutput = 'true';
    document.querySelector('#editor-notice').textContent = `JavaScript berjalan tanpa akses DOM atau jaringan · batas ${RUN_TIMEOUT_MS / 1000} detik.`;
    activeWorker.onmessage = (event) => {
        if (event.data?.type === 'log') appendOutput(event.data.message);
        if (event.data?.type === 'error') {
            appendOutput(`Error: ${event.data.message}`);
            document.querySelector('#editor-diagnostic').textContent = `Error JavaScript: ${event.data.message}`;
        }
        if (event.data?.type === 'done') {
            stopActiveWorker();
            if (output.textContent === 'Menjalankan JavaScript di Worker terisolasi…') {
                output.textContent = 'Program selesai tanpa output.';
            }
        }
    };
    activeWorker.onerror = (event) => {
        appendOutput(`Error JavaScript: ${event.message || 'Sintaks kode tidak valid.'}`);
        document.querySelector('#editor-diagnostic').textContent = `JavaScript gagal · baris ${event.lineno || '?'}`;
        stopActiveWorker();
    };
    workerTimeout = window.setTimeout(() => {
        stopActiveWorker();
        appendOutput(`Eksekusi dihentikan setelah batas ${RUN_TIMEOUT_MS / 1000} detik.`);
        document.querySelector('#editor-diagnostic').textContent = 'Eksekusi melewati batas waktu dan dihentikan.';
    }, RUN_TIMEOUT_MS);
}

function runCurrentCode() {
    const language = document.querySelector('#editor-language').value;
    const source = editorInstance?.getValue() ?? '';
    const preview = document.querySelector('#preview-frame');
    const notice = document.querySelector('#editor-notice');
    const diagnostic = document.querySelector('#editor-diagnostic');
    clearPreview(preview);
    if (!source.trim()) {
        notice.textContent = 'Editor kosong. Tulis kode sebelum menjalankan.';
        diagnostic.textContent = 'Tidak ada kode untuk dipratinjau.';
        return;
    }
    if (!RUNNABLE_LANGUAGES.has(language)) {
        notice.textContent = `${LANGUAGES[language].label} hanya tersedia sebagai editor; runner tidak disertakan pada GitHub Pages.`;
        return;
    }

    stopActiveWorker();
    diagnostic.textContent = 'Pemeriksaan sintaks editor tidak tersedia pada demo statis.';
    if (language === 'javascript') {
        runJavaScript(source);
        return;
    }

    if (language === 'html') {
        const validation = validateHtmlStructure(source);
        if (validation) {
            diagnostic.textContent = `Baris ${validation.line ?? '?'}: ${validation.message}`;
            notice.textContent = 'Perbaiki struktur HTML sebelum membuka pratinjau.';
            return;
        }
        preview.srcdoc = htmlCssPreviewDocument(source);
        notice.textContent = 'Pratinjau HTML/CSS diperbarui. Script dalam dokumen HTML dinonaktifkan.';
        return;
    }

    const validation = validateCssStructure(source);
    if (validation) {
        diagnostic.textContent = `Baris ${validation.line}: ${validation.message}`;
        notice.textContent = 'Perbaiki CSS sebelum membuka pratinjau.';
        return;
    }

    const cssSample = '<!doctype html><html lang="id"><head><title>Pratinjau CSS</title></head><body><main><h1>Pratinjau CSS</h1><p>Ubah aturan CSS untuk mengubah tampilan halaman ini.</p><button type="button">Contoh tombol</button></main></body></html>';
    preview.srcdoc = htmlCssPreviewDocument(cssSample, source);
    notice.textContent = 'Pratinjau CSS diperbarui.';
}

async function setupEditor() {
    const editorElement = document.querySelector('#code-editor');
    if (!editorElement) return;

    await loadMonaco();
    if (!editorElement.isConnected) return;

    const languageSelect = document.querySelector('#editor-language');
    const selectedLanguage = Object.hasOwn(LANGUAGES, state.activeLanguage) ? state.activeLanguage : 'html';
    languageSelect.value = selectedLanguage;
    editorModels = new Map(Object.entries(LANGUAGES).map(([id, language]) => [
        id,
        monaco.editor.createModel(
            state.editorDrafts[id] ?? language.example,
            language.monacoLanguage ?? id,
        ),
    ]));
    editorInstance = monaco.editor.create(editorElement, {
        model: editorModels.get(selectedLanguage),
        theme: 'vs-dark',
        automaticLayout: true,
        minimap: { enabled: false },
        scrollBeyondLastLine: false,
        lineNumbers: 'on',
        tabSize: 4,
        wordWrap: 'on',
        fontSize: 14,
        padding: { top: 14, bottom: 14 },
    });
    editorMarkersSubscription = monaco.editor.onDidChangeMarkers(updateEditorDiagnostics);
    editorInstance.onDidChangeModelContent(() => {
        window.clearTimeout(editorSaveTimer);
        editorSaveTimer = window.setTimeout(() => saveEditorDraft(languageSelect.value), 250);
        clearPreview();
        updateEditorDiagnostics();
    });
    languageSelect.addEventListener('change', () => {
        clearPreview();
        saveEditorDraft(state.activeLanguage);
        state.activeLanguage = languageSelect.value;
        saveState();
        editorInstance.setModel(editorModels.get(languageSelect.value));
        const canRun = RUNNABLE_LANGUAGES.has(languageSelect.value);
        document.querySelector('[data-action="run-code"]').disabled = !canRun;
        document.querySelector('#editor-notice').textContent = canRun
            ? `${LANGUAGES[languageSelect.value].label} siap. Kode berjalan hanya pada fitur sandbox yang tersedia.`
            : `${LANGUAGES[languageSelect.value].label} hanya dapat diedit; runner memerlukan backend.`;
        updateEditorDiagnostics();
    });
    document.querySelector('[data-action="run-code"]').addEventListener('click', runCurrentCode);
    document.querySelector('[data-action="reset-code"]').addEventListener('click', () => {
        const language = languageSelect.value;
        editorInstance.setValue(LANGUAGES[language].example);
        saveEditorDraft(language);
        document.querySelector('#editor-notice').textContent = 'Contoh kode dipulihkan.';
        notify('Contoh kode dipulihkan.');
    });
    document.querySelector('[data-action="copy-code"]').addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(editorInstance.getValue());
            notify('Kode disalin ke clipboard.');
        } catch (error) {
            console.error('Kode tidak dapat disalin ke clipboard.', error);
            notify('Clipboard tidak tersedia. Pilih dan salin kode secara manual.');
        }
    });
    document.querySelector('[data-action="download-code"]').addEventListener('click', () => {
        const language = languageSelect.value;
        const url = URL.createObjectURL(new Blob([editorInstance.getValue()], { type: 'text/plain;charset=utf-8' }));
        const link = document.createElement('a');
        link.href = url;
        link.download = `latihan.${LANGUAGES[language].extension}`;
        link.click();
        window.setTimeout(() => URL.revokeObjectURL(url), 0);
    });
    document.querySelector('[data-action="clear-output"]').addEventListener('click', () => {
        stopActiveWorker();
        const output = document.querySelector('#runner-output');
        output.textContent = 'Output dibersihkan.';
        output.dataset.hasOutput = 'false';
        document.querySelector('#editor-diagnostic').textContent = 'Belum ada diagnostik.';
    });
    document.querySelector('[data-action="run-code"]').disabled = !RUNNABLE_LANGUAGES.has(selectedLanguage);
    document.querySelector('#editor-notice').textContent = RUNNABLE_LANGUAGES.has(selectedLanguage)
        ? `${LANGUAGES[selectedLanguage].label} siap.`
        : `${LANGUAGES[selectedLanguage].label} hanya dapat diedit; runner memerlukan backend.`;
    updateEditorDiagnostics();
}

function bindInteractions(activeView) {
    document.querySelectorAll('[data-action="reset"]').forEach((button) => {
        button.addEventListener('click', () => {
            state = structuredClone(INITIAL_STATE);
            saveState();
            location.hash = '#dashboard';
            render();
            notify('Progres dan draft demo sudah direset.');
        });
    });
    document.querySelectorAll('[data-action="complete-lesson"]').forEach((button) => {
        button.addEventListener('click', () => {
            const key = `${button.dataset.course}:${button.dataset.lesson}`;
            if (!state.completedLessons.includes(key)) state.completedLessons.push(key);
            saveState();
            render();
            notify('Progres tersimpan di browser ini.');
        });
    });
    document.querySelectorAll('[data-action="edit-exercise"]').forEach((button) => {
        button.addEventListener('click', () => {
            const language = Object.hasOwn(LANGUAGES, button.dataset.language) ? button.dataset.language : 'html';
            state.activeLanguage = language;
            state.editorDrafts[language] = button.dataset.code ?? LANGUAGES[language].example;
            saveState();
            location.hash = '#editor';
        });
    });
    document.querySelectorAll('[data-action="retry-quiz"]').forEach((button) => {
        button.addEventListener('click', () => {
            const [, slug, quizIndex] = currentRoute();
            delete state.quizResults[`${slug}:${quizIndex}`];
            saveState();
            render();
        });
    });

    if (activeView === 'catalog') {
        const input = document.querySelector('#course-search');
        const category = document.querySelector('#course-category');
        const results = document.querySelector('#course-results');
        const count = document.querySelector('#course-count');
        const filter = () => {
            const term = input.value.trim().toLocaleLowerCase('id');
            const selectedCategory = category.value;
            const matches = courses.filter((course) =>
                `${course.title} ${course.category} ${course.level}`.toLocaleLowerCase('id').includes(term)
                && (!selectedCategory || course.category === selectedCategory),
            );
            results.innerHTML = matches.map(courseCard).join('') || '<div class="empty-state">Kursus tidak ditemukan. Coba kata kunci atau kategori lain.</div>';
            count.textContent = `Menampilkan ${matches.length} dari ${courses.length} kursus gratis`;
        };
        input.addEventListener('input', filter);
        category.addEventListener('change', filter);
        filter();
    }

    if (activeView === 'quiz') {
        const form = document.querySelector('#quiz-form');
        if (form) {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                const [, slug, quizIndex] = currentRoute();
                const course = courses.find((item) => item.slug === slug);
                const quiz = course?.quizzes[Number(quizIndex)];
                if (!course || !quiz) return;
                const formData = new FormData(form);
                const answers = quiz.questions.map((_, index) => {
                    const answer = formData.get(`question-${index}`);
                    return answer === null ? -1 : Number(answer);
                });
                const totalPoints = quiz.questions.reduce((total, question) => total + question.points, 0);
                const earnedPoints = quiz.questions.reduce((total, question, index) =>
                    total + (question.options[answers[index]]?.correct ? question.points : 0), 0,
                );
                const score = totalPoints ? Math.round(earnedPoints / totalPoints * 100) : 0;
                state.quizResults[`${course.slug}:${quizIndex}`] = { score, answers };
                saveState();
                render();
                notify('Jawaban kuis dinilai di browser ini.');
            });
        }
    }

    if (activeView === 'editor') {
        void setupEditor().catch((error) => {
            console.error('Editor statis gagal disiapkan.', error);
            const notice = document.querySelector('#editor-notice');
            if (notice) notice.textContent = `Editor gagal dimuat: ${error.message}`;
        });
    }
}

async function loadCourseContent() {
    const response = await fetch('./static-demo-content.json');
    if (!response.ok) throw new Error(`Materi kursus gagal dimuat (HTTP ${response.status}).`);
    const payload = await response.json();
    if (payload.version !== 1 || !Array.isArray(payload.courses) || payload.courses.length === 0) {
        throw new Error('Berkas materi kursus tidak berisi kurikulum statis yang valid.');
    }
    courses = payload.courses;
    render();
}

window.addEventListener('hashchange', render);
loadCourseContent().catch((error) => {
    console.error('Demo statis tidak dapat dimulai.', error);
    document.querySelector('#app').innerHTML = `<main class="landing">
        <p class="eyebrow">Materi demo tidak tersedia</p>
        <h1>Gagal memuat kurikulum.</h1>
        <p class="lead">${escapeHtml(error.message)} Muat ulang halaman atau laporkan masalah pada repositori.</p>
    </main>`;
});
