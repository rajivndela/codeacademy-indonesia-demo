const STORAGE_KEY = 'codeacademy-static-demo-v1';
const INITIAL_STATE = { completedLessons: ['html-css:0'] };

const courses = [
    {
        slug: 'html-css',
        title: 'Dasar HTML & CSS',
        category: 'Frontend',
        level: 'Pemula',
        premium: false,
        description: 'Susun halaman web dengan HTML semantik, lalu percantik dengan CSS.',
        lessons: [
            { title: 'Mengenal struktur HTML', text: 'HTML memberi struktur pada halaman web. Elemen seperti heading, paragraf, tautan, dan daftar membantu browser memahami isi halaman.' },
            { title: 'Membuat halaman pertamamu', text: 'Gunakan elemen yang tepat untuk setiap bagian. Mulailah dari judul, beberapa paragraf, lalu tambahkan tautan yang bermakna.' },
            { title: 'Dasar tampilan dengan CSS', text: 'CSS mengatur warna, jarak, ukuran, dan tata letak. Cobalah mengubah satu aturan pada satu waktu untuk melihat dampaknya.' },
        ],
    },
    {
        slug: 'javascript',
        title: 'JavaScript untuk Pemula',
        category: 'Pemrograman',
        level: 'Pemula',
        premium: false,
        description: 'Pelajari variabel, kondisi, fungsi, dan cara membuat halaman lebih interaktif.',
        lessons: [
            { title: 'Variabel dan nilai', text: 'Variabel menyimpan nilai yang dapat digunakan kembali. Pilih nama yang jelas agar alur program mudah dibaca.' },
            { title: 'Kondisi dan keputusan', text: 'Gunakan kondisi untuk memilih tindakan berdasarkan keadaan program.' },
            { title: 'Fungsi sederhana', text: 'Fungsi mengelompokkan instruksi agar dapat dipanggil saat dibutuhkan.' },
            { title: 'Berinteraksi dengan halaman', text: 'Browser menyediakan API untuk merespons aksi pengguna dan memperbarui tampilan.' },
        ],
    },
    {
        slug: 'python',
        title: 'Python Dasar',
        category: 'Pemrograman',
        level: 'Pemula',
        premium: false,
        description: 'Mulai belajar Python dengan contoh ringkas dan latihan bertahap.',
        lessons: [
            { title: 'Sintaks dan output', text: 'Python menggunakan sintaks yang ringkas. Fungsi print() menampilkan informasi ke output program.' },
            { title: 'Tipe data dasar', text: 'Kenali teks, angka, boolean, dan cara menyimpan nilai dalam variabel.' },
            { title: 'Perulangan', text: 'Perulangan membantu menjalankan instruksi berulang tanpa menyalin baris kode.' },
            { title: 'Menyusun program kecil', text: 'Gabungkan variabel, kondisi, dan fungsi untuk membuat program sederhana.' },
        ],
    },
    {
        slug: 'laravel',
        title: 'Membangun Aplikasi Laravel',
        category: 'Backend',
        level: 'Menengah',
        premium: true,
        description: 'Kenali routing, controller, dan pola aplikasi web dengan Laravel.',
        lessons: [
            { title: 'Pengenalan Laravel', text: 'Laravel menyediakan struktur dan alat untuk membangun aplikasi web dengan PHP.' },
            { title: 'Routing dan controller', text: 'Route menghubungkan URL ke tindakan aplikasi.' },
            { title: 'Tampilan dan data', text: 'Blade membantu menyusun halaman yang menggunakan data aplikasi.' },
        ],
    },
];

function readState() {
    const saved = localStorage.getItem(STORAGE_KEY);
    if (!saved) return structuredClone(INITIAL_STATE);

    try {
        const parsed = JSON.parse(saved);
        return {
            completedLessons: Array.isArray(parsed.completedLessons)
                ? parsed.completedLessons.filter((item) => typeof item === 'string')
                : [...INITIAL_STATE.completedLessons],
        };
    } catch (error) {
        console.error('Data progres demo tidak dapat dibaca; progres awal digunakan.', error);
        return structuredClone(INITIAL_STATE);
    }
}

let state = readState();

function saveState() {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
}

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    })[character]);
}

function courseProgress(course) {
    const completed = course.lessons.filter((_, index) =>
        state.completedLessons.includes(`${course.slug}:${index}`),
    ).length;
    return { completed, total: course.lessons.length, percent: Math.round(completed / course.lessons.length * 100) };
}

function nextLessonIndex(course) {
    const index = course.lessons.findIndex((_, lessonIndex) =>
        !state.completedLessons.includes(`${course.slug}:${lessonIndex}`),
    );
    return index === -1 ? course.lessons.length - 1 : index;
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
    const action = course.premium
        ? `<a class="button button-small button-quiet" href="#premium">Lihat akses</a>`
        : `<a class="button button-small button-quiet" href="#course/${course.slug}">Buka kursus</a>`;

    return `<article class="course-card" data-course="${course.slug}">
        <div class="card-top">
            <span class="status-pill ${course.premium ? 'premium' : 'free'}">${course.premium ? 'Premium' : 'Gratis'}</span>
            <span class="level">${course.level}</span>
        </div>
        <p class="tag">${course.category}</p>
        <h3>${course.title}</h3>
        <p>${course.description}</p>
        ${progressMarkup(course)}
        <div class="card-actions">${action}</div>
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
                <a class="small" href="https://github.com/rajivndela/codeacademy-indonesia-demo" target="_blank" rel="noopener noreferrer">Lihat repositori ↗</a>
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
    return `<section class="welcome-row">
        <div><p class="tag">Ruang belajarmu</p><h1>Selamat datang, Siswa Demo</h1><p class="muted">Lanjutkan belajar dengan langkah kecil hari ini.</p></div>
        <a class="button button-primary" href="#catalog">Jelajahi kursus <span aria-hidden="true">→</span></a>
    </section>
    <section class="grid stats-grid" aria-label="Ringkasan progres">
        <article class="stat"><span class="stat-label">Kursus dipelajari</span><strong class="stat-value">${activeCourses.length}</strong></article>
        <article class="stat"><span class="stat-label">Pelajaran selesai</span><strong class="stat-value">${completedLessons}</strong></article>
        <article class="stat"><span class="stat-label">Sertifikat demo</span><strong class="stat-value">0</strong></article>
        <article class="stat"><span class="stat-label">Target minggu ini</span><strong class="stat-value">3 hari</strong></article>
    </section>
    <section>
        <div class="section-heading"><div><p class="tag">Lanjutkan progres</p><h2>Kursus saya</h2></div><a href="#catalog">Lihat katalog →</a></div>
        <div class="grid course-grid">${activeCourses.map(courseCard).join('')}</div>
    </section>
    <p class="footer-note">Progres disimpan di penyimpanan lokal browser ini saja. Menghapus data browser akan menghapus progres demo.</p>`;
}

function catalogPage() {
    return `<section class="page-intro">
        <p class="tag">Katalog belajar</p><h1 class="page-title">Temukan kursus berikutnya.</h1>
        <p>Contoh katalog untuk akun siswa demo. Pencarian dan filter berjalan di browser.</p>
    </section>
    <label class="search-row"><span aria-hidden="true">⌕</span><input id="course-search" class="search-input" type="search" placeholder="Cari HTML, JavaScript, Python..." aria-label="Cari kursus"></label>
    <p id="course-count" class="muted small"></p>
    <div id="course-results" class="grid course-grid">${courses.map(courseCard).join('')}</div>`;
}

function coursePage(slug) {
    const course = courses.find((item) => item.slug === slug);
    if (!course) return notFoundPage();
    const list = course.lessons.map((lesson, index) => {
        const done = state.completedLessons.includes(`${course.slug}:${index}`);
        return `<div class="lesson-row">
            <div><strong>${done ? '✓ ' : `${index + 1}. `}${lesson.title}</strong><span class="muted small">${done ? 'Selesai' : 'Materi · 5 menit'}</span></div>
            <a href="#lesson/${course.slug}/${index}">${done ? 'Ulangi' : 'Mulai'} →</a>
        </div>`;
    }).join('');

    return `<section class="page-intro">
        <a class="small" href="#catalog">← Kembali ke katalog</a>
        <p class="tag" style="margin-top:1.3rem">${course.category} · ${course.level}</p>
        <h1 class="page-title">${course.title}</h1><p>${course.description}</p>
        ${progressMarkup(course)}
        ${course.premium ? '<div class="notice">Kursus ini hanya pratinjau Premium; langganan dan pembayaran tidak tersedia di demo statis.</div>' : ''}
    </section>
    <section class="panel"><div class="section-heading" style="margin-top:0"><div><p class="tag">Rencana belajar</p><h2>Materi kursus</h2></div>
        ${course.premium ? '<a class="button button-small" href="#premium">Lihat paket</a>' : `<a class="button button-small button-primary" href="#lesson/${course.slug}/${nextLessonIndex(course)}">Lanjutkan belajar</a>`}
    </div><div class="lesson-list">${list}</div></section>`;
}

function lessonPage(slug, requestedIndex) {
    const course = courses.find((item) => item.slug === slug);
    if (!course || course.premium) return notFoundPage();
    const index = Number.parseInt(requestedIndex, 10);
    if (!Number.isInteger(index) || index < 0 || index >= course.lessons.length) return notFoundPage();
    const lesson = course.lessons[index];
    const key = `${course.slug}:${index}`;
    const isComplete = state.completedLessons.includes(key);
    const next = index + 1;
    return `<section class="page-intro">
        <a class="small" href="#course/${course.slug}">← ${course.title}</a>
        <p class="tag" style="margin-top:1.3rem">Pelajaran ${index + 1} dari ${course.lessons.length}</p>
        <h1 class="page-title">${lesson.title}</h1>
        ${progressMarkup(course)}
    </section>
    <article class="panel lesson-body">
        <h2>${lesson.title}</h2><p>${lesson.text}</p>
        <h3>Coba ingat</h3><ul><li>Mulai dari satu konsep sederhana.</li><li>Praktikkan, lalu periksa kembali hasilnya.</li></ul>
        <div class="callout">Demo ini menampilkan contoh materi. Akun, pengumpulan tugas, dan sinkronisasi server tidak tersedia.</div>
        <div class="card-actions" style="margin-top:1.5rem">
            <button class="button ${isComplete ? '' : 'button-primary'}" type="button" data-action="complete-lesson" data-course="${course.slug}" data-lesson="${index}">${isComplete ? 'Pelajaran selesai ✓' : 'Tandai selesai'}</button>
            ${next < course.lessons.length ? `<a class="button button-quiet" href="#lesson/${course.slug}/${next}">Pelajaran berikutnya →</a>` : `<a class="button button-quiet" href="#course/${course.slug}">Kembali ke kursus →</a>`}
        </div>
    </article>`;
}

function editorPage() {
    const starterCode = '<!doctype html>\n<html lang="id">\n<head>\n  <style>\n    body { font-family: system-ui; padding: 2rem; color: #17351f; }\n    h1 { color: #247a27; }\n  </style>\n</head>\n<body>\n  <h1>Halo, dunia!</h1>\n  <p>Ubah HTML ini, lalu jalankan pratinjau.</p>\n</body>\n</html>';
    return `<section class="page-intro">
        <p class="tag">Ruang praktik</p><h1 class="page-title">Code Editor</h1>
        <p>Pratinjau HTML berjalan di iframe terisolasi. Kode JavaScript dan permintaan jaringan sengaja dinonaktifkan.</p>
        <div class="notice">Ini bukan runner Laravel. Jangan masukkan data pribadi; kode hanya berlaku di sesi browser ini.</div>
    </section>
    <div class="editor-grid">
        <section class="editor-panel" aria-label="Editor HTML">
            <div class="editor-toolbar"><strong>HTML · Editor</strong><button class="button button-small" type="button" data-action="reset-editor">Pulihkan contoh</button></div>
            <textarea id="editor-code" class="code-input" spellcheck="false" aria-label="Kode HTML">${escapeHtml(starterCode)}</textarea>
            <div class="editor-actions" style="padding:.8rem 1rem"><button class="button button-primary button-small" type="button" data-action="run-preview">Jalankan pratinjau</button><span id="preview-status" class="muted small">Pratinjau aman</span></div>
        </section>
        <section class="editor-panel" aria-label="Hasil pratinjau">
            <div class="editor-toolbar"><strong>Hasil</strong><span class="small">Tanpa akses server</span></div>
            <iframe id="preview-frame" class="preview-frame" title="Pratinjau HTML" sandbox=""></iframe>
        </section>
    </div>`;
}

function certificatesPage() {
    return `<section class="page-intro"><p class="tag">Pencapaian</p><h1 class="page-title">Sertifikat</h1><p>Bagian ini hanya pratinjau; demo statis tidak menerbitkan sertifikat resmi.</p></section>
        <div class="certificate-sample"><p class="tag">CodeAcademy Indonesia · Contoh</p><h2>Sertifikat belajar</h2><p class="muted">Siswa Demo</p><p>Sertifikat akan tersedia setelah kursus diselesaikan pada aplikasi dengan backend.</p><span class="status-pill">Pratinjau saja</span></div>`;
}

function premiumPage() {
    return `<section class="page-intro"><p class="tag">Paket belajar</p><h1 class="page-title">Premium</h1><p>Konten ini memperlihatkan contoh pilihan paket. Pembayaran tidak aktif di versi statis.</p></section>
        <div class="grid course-grid">
            <article class="course-card"><span class="status-pill free">Gratis</span><h3>Mulai belajar</h3><p>Akses contoh materi dasar pada katalog demo.</p><button class="button button-small button-quiet" type="button" data-action="demo-notice">Paket aktif untuk demo</button></article>
            <article class="course-card"><span class="status-pill premium">Premium</span><h3>Belajar lebih lanjut</h3><p>Contoh akses materi tingkat menengah dan lanjutan.</p><button class="button button-small" type="button" data-action="demo-notice">Pembayaran dinonaktifkan</button></article>
        </div>
        <div class="notice">Tidak ada transaksi, pendaftaran, atau langganan sungguhan yang dibuat dari halaman ini.</div>`;
}

function notFoundPage() {
    return `<section class="empty-state"><h1>Halaman demo tidak ditemukan</h1><a href="#dashboard">Kembali ke dashboard</a></section>`;
}

function currentRoute() {
    return location.hash.replace(/^#\/?/, '').split('/').filter(Boolean);
}

function render() {
    const [view = 'home', first, second] = currentRoute();
    if (view === 'home') {
        document.querySelector('#app').innerHTML = `<main class="landing">
            <p class="eyebrow">Demo publik · tanpa akun sungguhan</p>
            <h1>Belajar coding.<br><span>Bangun masa depan.</span></h1>
            <p class="lead">Jelajahi contoh dashboard siswa, katalog kursus, progres belajar, dan editor HTML yang berjalan aman di browser.</p>
            <a class="button button-primary" href="#dashboard">Buka demo siswa</a>
            <p class="fine-print">Simulasi statis untuk satu profil siswa. Tanpa password; progres hanya tersimpan di browser ini.</p>
        </main>`;
        return;
    }

    const pages = {
        dashboard: () => dashboardPage(),
        catalog: () => catalogPage(),
        course: () => coursePage(first),
        lesson: () => lessonPage(first, second),
        editor: () => editorPage(),
        certificates: () => certificatesPage(),
        premium: () => premiumPage(),
    };
    const content = (pages[view] ?? notFoundPage)();
    document.querySelector('#app').innerHTML = shell(content, view);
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

function sanitizedPreview(source) {
    const parsed = new DOMParser().parseFromString(source, 'text/html');
    parsed.querySelectorAll('script, iframe, object, embed, form, base, meta, link, svg, math').forEach((node) => node.remove());
    parsed.querySelectorAll('*').forEach((element) => {
        for (const attribute of [...element.attributes]) {
            const name = attribute.name.toLowerCase();
            const value = attribute.value.trim().toLowerCase();
            if (name.startsWith('on') || ['srcdoc', 'formaction'].includes(name)) {
                element.removeAttribute(attribute.name);
            } else if (['src', 'href', 'xlink:href'].includes(name) && !value.startsWith('data:image/')) {
                element.removeAttribute(attribute.name);
            }
        }
    });

    const styles = [...parsed.head.querySelectorAll('style')].map((style) =>
        style.textContent.replace(/<\/style/gi, '<\\/style'),
    ).join('\n');
    const policy = "default-src 'none'; script-src 'none'; style-src 'unsafe-inline'; img-src data:; font-src data:; form-action 'none'; base-uri 'none'";
    return `<!doctype html><html lang="id"><head><meta charset="utf-8"><meta http-equiv="Content-Security-Policy" content="${policy}"><style>body{font-family:system-ui,sans-serif;padding:1rem}${styles}</style></head><body>${parsed.body.innerHTML}</body></html>`;
}

function bindInteractions(activeView) {
    document.querySelectorAll('[data-action="reset"]').forEach((button) => {
        button.addEventListener('click', () => {
            state = structuredClone(INITIAL_STATE);
            saveState();
            location.hash = '#dashboard';
            render();
            notify('Progres demo sudah direset.');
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

    document.querySelectorAll('[data-action="demo-notice"]').forEach((button) => {
        button.addEventListener('click', () => notify('Fitur transaksi tidak tersedia pada demo statis.'));
    });

    if (activeView === 'catalog') {
        const input = document.querySelector('#course-search');
        const results = document.querySelector('#course-results');
        const count = document.querySelector('#course-count');
        const filter = () => {
            const term = input.value.trim().toLocaleLowerCase('id');
            const matches = courses.filter((course) =>
                `${course.title} ${course.category} ${course.level}`.toLocaleLowerCase('id').includes(term),
            );
            results.innerHTML = matches.map(courseCard).join('') || '<div class="empty-state">Kursus tidak ditemukan. Coba kata kunci lain.</div>';
            count.textContent = `Menampilkan ${matches.length} dari ${courses.length} kursus demo`;
        };
        input.addEventListener('input', filter);
        filter();
    }

    if (activeView === 'editor') {
        const editor = document.querySelector('#editor-code');
        const preview = document.querySelector('#preview-frame');
        const status = document.querySelector('#preview-status');
        const original = editor.value;
        const run = () => {
            preview.srcdoc = sanitizedPreview(editor.value);
            status.textContent = 'Pratinjau diperbarui · script dan jaringan diblokir';
        };
        run();
        document.querySelector('[data-action="run-preview"]').addEventListener('click', run);
        document.querySelector('[data-action="reset-editor"]').addEventListener('click', () => {
            editor.value = original;
            run();
            notify('Contoh HTML dipulihkan.');
        });
    }
}

window.addEventListener('hashchange', render);
render();
