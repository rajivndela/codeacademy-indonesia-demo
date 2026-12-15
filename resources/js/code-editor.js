import * as monaco from 'monaco-editor';
import { validateHtmlStructure } from './html-validation.js';

globalThis.MonacoEnvironment = {
    getWorker(_workerId, label) {
        const workers = {
            json: '/monaco/json.worker.js',
            css: '/monaco/css.worker.js',
            scss: '/monaco/css.worker.js',
            less: '/monaco/css.worker.js',
            html: '/monaco/html.worker.js',
            handlebars: '/monaco/html.worker.js',
            razor: '/monaco/html.worker.js',
            typescript: '/monaco/ts.worker.js',
            javascript: '/monaco/ts.worker.js',
            python: '/monaco/editor.worker.js',
            php: '/monaco/editor.worker.js',
        };
        return new Worker(workers[label] || '/monaco/editor.worker.js');
    },
};

const languageNames = {
    html: 'HTML',
    css: 'CSS',
    javascript: 'JavaScript',
    php: 'PHP',
    python: 'Python',
    typescript: 'TypeScript',
    sql: 'SQL (MySQL)',
    bash: 'Bash',
    dart: 'Dart',
};

const languageExtensions = {
    html: 'html',
    css: 'css',
    javascript: 'js',
    php: 'php',
    python: 'py',
    typescript: 'ts',
    sql: 'sql',
    bash: 'sh',
    dart: 'dart',
};

const languageIcons = {
    html: 'bi-filetype-html',
    css: 'bi-filetype-css',
    javascript: 'bi-filetype-js',
    php: 'bi-filetype-php',
    python: 'bi-filetype-py',
    typescript: 'bi-filetype-tsx',
    sql: 'bi-database',
    bash: 'bi-terminal',
    dart: 'bi-code-slash',
};

const browserLanguages = ['html', 'css', 'javascript'];
const monacoLanguageIds = {
    bash: 'shell',
};

const languageGuides = {
    html: {
        title: 'Struktur halaman HTML',
        description: 'Contoh ini membuat dokumen HTML lengkap dengan tombol interaktif. Tag yang belum berpasangan menghentikan preview dan harus diperbaiki sendiri; browser tidak akan melengkapinya.',
        practice: 'Buat halaman sederhana dengan judul dan paragraf, lalu jalankan untuk melihat hasilnya.',
        reference: 'Dokumentasi resmi HTML',
        url: 'https://developer.mozilla.org/id/docs/Web/HTML',
    },
    css: {
        title: 'Gaya dan tata letak CSS',
        description: 'Contoh CSS mengatur font dan warna dasar, merapikan box model, memusatkan konten, lalu memberi gaya tombol pada preview.',
        practice: 'Ubah warna judul dan jarak halaman. Jalankan kode untuk membandingkan tampilan sebelum dan sesudah.',
        reference: 'Dokumentasi resmi CSS',
        url: 'https://developer.mozilla.org/id/docs/Web/CSS',
    },
    javascript: {
        title: 'Interaksi dengan JavaScript',
        description: 'Contoh ini mencari tombol dan area output, memasang event klik, lalu menampilkan pesan pada halaman dan console saat tombol ditekan.',
        practice: 'Ubah teks pada halaman menggunakan JavaScript dan periksa pesan yang muncul di Output Console.',
        reference: 'Dokumentasi resmi JavaScript',
        url: 'https://developer.mozilla.org/id/docs/Web/JavaScript',
    },
    php: {
        title: 'Logika dasar PHP',
        description: 'Contoh ini mendeklarasikan fungsi main, menyimpan sapaan pada variabel, lalu mencetaknya. PHP dijalankan di container terisolasi.',
        practice: 'Ubah nilai variabel pada contoh PHP, jalankan program, lalu amati hasilnya di Output Console.',
        reference: 'Dokumentasi resmi PHP',
        url: 'https://www.php.net/manual/id/',
    },
    python: {
        title: 'Logika dasar Python',
        description: 'Contoh ini membuat fungsi main, menyimpan sapaan, lalu mencetaknya. Blok __main__ menjalankan fungsi saat file dieksekusi langsung.',
        practice: 'Ubah pesan atau nilai pada contoh Python, jalankan program, lalu periksa hasilnya di Output Console.',
        reference: 'Dokumentasi resmi Python',
        url: 'https://docs.python.org/id/3/',
    },
    typescript: {
        title: 'Dasar TypeScript',
        description: 'Contoh ini mendefinisikan tipe Lesson, memformat data pelajaran lewat fungsi, lalu mencetak hasilnya dengan Node.js.',
        practice: 'Ubah tipe atau nilai pada objek pelajaran, jalankan kode, lalu amati hasilnya di Output Console.',
        reference: 'Dokumentasi resmi TypeScript',
        url: 'https://www.typescriptlang.org/docs/',
    },
    sql: {
        title: 'Dasar SQL dengan MySQL',
        description: 'Contoh ini membuat tabel lessons, memasukkan dua baris data, lalu mengambil dan mengurutkan seluruh baris. Database MySQL direset setiap dijalankan.',
        practice: 'Ubah data atau query SELECT, lalu jalankan untuk melihat hasil tabel di Output Console.',
        reference: 'Dokumentasi resmi MySQL',
        url: 'https://dev.mysql.com/doc/',
    },
    bash: {
        title: 'Dasar Bash',
        description: 'Contoh ini menyimpan nama siswa dan daftar kursus, menampilkan sapaan, lalu memakai perulangan untuk mencetak setiap kursus.',
        practice: 'Ubah variabel atau daftar course, lalu jalankan skrip untuk melihat outputnya.',
        reference: 'GNU Bash Reference Manual',
        url: 'https://www.gnu.org/software/bash/manual/',
    },
    dart: {
        title: 'Dasar Dart',
        description: 'Contoh ini menyimpan nama dan daftar kursus, mencetak sapaan, lalu memakai perulangan untuk menampilkan setiap kursus di console Dart.',
        practice: 'Ubah variabel atau fungsi pada contoh Dart, lalu jalankan untuk melihat output console.',
        reference: 'Dokumentasi resmi Dart',
        url: 'https://dart.dev/language',
    },
};

const examples = {
    html: `<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Belajar HTML</title>
</head>
<body>
    <main>
        <h1>Halo Dunia</h1>
        <p>Belajar HTML bersama CodeAcademy.</p>
        <button id="demo" type="button">Klik saya</button>
        <p id="output" aria-live="polite"></p>
    </main>
    <script>
        document.querySelector('#demo').addEventListener('click', () => {
            document.querySelector('#output').textContent = 'Tombol berhasil digunakan!';
            console.log('Tombol berhasil digunakan!');
        });
    </script>
</body>
</html>`,
    css: `:root {
    font-family: system-ui, sans-serif;
    color: #1f2937;
    background: #f8fafc;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 2rem;
}

main {
    max-width: 40rem;
    margin: 0 auto;
}

h1 {
    color: #087f5b;
}

button {
    padding: 0.6rem 1rem;
    border: 0;
    border-radius: 0.4rem;
    color: white;
    background: #087f5b;
    cursor: pointer;
}`,
    javascript: `'use strict';

function main() {
    const button = document.querySelector('#demo');
    const output = document.querySelector('#output');

    function showMessage() {
        const message = 'JavaScript berjalan!';
        output.textContent = message;
        console.log(message);
    }

    button.addEventListener('click', showMessage);
    console.log('JavaScript siap. Klik tombol pada pratinjau.');
}

main();`,
    php: `<?php
declare(strict_types=1);

function main(): void
{
    $message = 'Halo dari PHP';
    echo $message . PHP_EOL;
}

main();`,
    python: `def main() -> None:
    message = "Halo dari Python"
    print(message)


if __name__ == "__main__":
    main()`,
    typescript: `interface Lesson {
    title: string;
    durationMinutes: number;
}

function describeLesson(lesson: Lesson): string {
    return \`\${lesson.title} · \${lesson.durationMinutes} menit\`;
}

function main(): void {
    const lesson: Lesson = {
        title: 'Belajar TypeScript',
        durationMinutes: 30,
    };

    console.log(describeLesson(lesson));
}

main();`,
    sql: `CREATE TABLE lessons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    duration_minutes INT NOT NULL
);

INSERT INTO lessons (title, duration_minutes)
VALUES
    ('Belajar SQL', 30),
    ('Mengenal MySQL', 45);

SELECT id, title, duration_minutes
FROM lessons
ORDER BY id;`,
    bash: `#!/usr/bin/env bash
set -euo pipefail

student="Rajiv"
courses=("HTML" "CSS" "JavaScript")

printf 'Halo, %s!\\n' "$student"
for course in "\${courses[@]}"; do
    printf 'Materi: %s\\n' "$course"
done`,
    dart: `void main() {
  final student = 'Rajiv';
  final courses = ['Dart', 'Flutter'];

  print('Halo, $student!');
  for (final course in courses) {
    print('Materi: $course');
  }
}`,
};

const languageSelect = document.getElementById('language');
const editorLanguageLabel = document.getElementById('editorLanguageLabel');
const runButton = document.getElementById('runCode');
const resetButton = document.getElementById('resetCode');
const copyButton = document.getElementById('copyCode');
const downloadButton = document.getElementById('downloadCode');
const preview = document.getElementById('preview');
const previewPanel = document.getElementById('previewPanel');
const runnerOutput = document.getElementById('runnerOutput');
const runnerNotice = document.getElementById('runnerNotice');
const clearOutputButton = document.getElementById('clearOutput');
const diagnosticStatus = document.getElementById('diagnosticStatus');
const clueButton = document.getElementById('requestClue');
const cluePanel = document.getElementById('cluePanel');
const clueTitle = document.getElementById('clueTitle');
const clueText = document.getElementById('clueText');
const quotaElement = document.getElementById('clueQuota');
const guideTitle = document.getElementById('editorGuideTitle');
const guideText = document.getElementById('editorGuideText');
const practiceText = document.getElementById('editorPracticeText');
const referenceLink = document.getElementById('editorReference');
const referenceText = document.getElementById('editorReferenceText');
const languageIcon = document.getElementById('editorLanguageIcon');

const drafts = { ...examples };
let language = languageSelect.value;
let diagnostic = '';
let diagnosticLine = null;
let diagnosticSource = '';
let contextCluesUsed = 0;
const quota = {
    limit: quotaElement.dataset.limit === '' ? null : Number(quotaElement.dataset.limit),
    used: Number(quotaElement.dataset.used),
};

const editor = monaco.editor.create(document.getElementById('codeEditor'), {
    value: drafts[language],
    language: monacoLanguageIds[language] || language,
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

function updateQuota(data = {}) {
    if (Object.hasOwn(data, 'limit')) quota.limit = data.limit;
    if (Number.isInteger(data.used)) quota.used = data.used;

    if (quota.limit === null) {
        quotaElement.textContent = `Clue tanpa batas · ${quota.used} digunakan bulan ini`;
    } else {
        const remaining = Math.max(0, quota.limit - quota.used);
        quotaElement.textContent = `${remaining} clue tersisa bulan ini`;
    }

    quotaElement.dataset.limit = quota.limit === null ? '' : String(quota.limit);
    quotaElement.dataset.used = String(quota.used);
    updateClueButton();
}

function updateClueButton() {
    const quotaEmpty = quota.limit !== null && quota.used >= quota.limit;
    clueButton.disabled = quotaEmpty || contextCluesUsed >= 3;
    clueButton.title = contextCluesUsed >= 3
        ? 'Ubah kode atau jalankan ulang untuk memulai diagnosis baru.'
        : quotaEmpty
            ? 'Kuota clue bulanan telah habis.'
            : '';
}

function hideClue() {
    cluePanel.classList.add('d-none');
    clueTitle.textContent = '';
    clueText.textContent = '';
}

function setDiagnostic(message, line = null, source = '') {
    const nextMessage = message || '';
    const nextLine = Number.isInteger(line) ? line : null;
    const changed = nextMessage !== diagnostic || nextLine !== diagnosticLine;

    if (changed) {
        contextCluesUsed = 0;
        hideClue();
    }

    diagnostic = nextMessage;
    diagnosticLine = nextLine;
    diagnosticSource = source;

    if (diagnostic) {
        diagnosticStatus.textContent = diagnosticLine
            ? `Error terdeteksi · baris ${diagnosticLine}\n${diagnostic}`
            : `Error terdeteksi\n${diagnostic}`;
        diagnosticStatus.classList.add('is-error');
    } else {
        diagnosticStatus.textContent = 'Belum ada diagnostik dari editor atau runner. Jalankan kode dan periksa hasilnya.';
        diagnosticStatus.classList.remove('is-error');
    }

    updateClueButton();
}

function resetAssistance() {
    contextCluesUsed = 0;
    setDiagnostic('', null, '');
    hideClue();
    updateClueButton();
}

function setNotice(message, visible = true) {
    runnerNotice.textContent = message;
    runnerNotice.classList.toggle('d-none', !visible);
}

function showEmptyCodeState() {
    invalidatePreview();
    setNotice('Editor kosong. Tulis kode sebelum menjalankan.', true);
    setOutput('Tidak ada kode untuk dijalankan.');
    setDiagnostic('', null, '');
}

function setOutput(message) {
    runnerOutput.textContent = message || 'Output program akan muncul di sini setelah kode dijalankan.';
    runnerOutput.dataset.hasOutput = message ? 'true' : 'false';
}

function appendOutput(message) {
    const current = runnerOutput.dataset.hasOutput === 'true' ? runnerOutput.textContent : '';
    setOutput(`${current}${current ? '\n' : ''}${message}`.slice(0, 10000));
}

function removeSuccessStatus() {
    if (runnerOutput.dataset.hasOutput !== 'true') return;

    const output = runnerOutput.textContent
        .split('\n')
        .filter((line) => line !== 'Program berjalan dengan sukses.')
        .join('\n');
    setOutput(output);
}

function updateLanguageGuide() {
    const guide = languageGuides[language];
    languageIcon.className = `bi ${languageIcons[language]}`;
    guideTitle.textContent = guide.title;
    guideText.textContent = guide.description;
    practiceText.textContent = guide.practice;
    referenceLink.href = guide.url;
    referenceText.textContent = guide.reference;
}

function getErrorLine(message) {
    const match = message.match(/(?:line|on line)\s*(\d+)/i)
        || message.match(/:(\d+):\d+/);

    return match ? Number(match[1]) : null;
}

function createRunToken() {
    return globalThis.crypto?.randomUUID?.()
        || `${Date.now()}-${Math.random().toString(36).slice(2)}`;
}

function invalidatePreview() {
    const token = createRunToken();
    preview.dataset.pendingToken = token;
    preview.dataset.runToken = token;
    preview.onload = null;
    preview.srcdoc = '';
    previewPanel.classList.add('d-none');
}

function updateMonacoDiagnostics() {
    const model = editor.getModel();
    if (!model) return;

    const markers = monaco.editor.getModelMarkers({ resource: model.uri })
        .filter((marker) => marker.severity >= monaco.MarkerSeverity.Warning)
        .sort((left, right) => left.startLineNumber - right.startLineNumber);
    const first = markers[0];

    if (first) {
        setDiagnostic(`Baris ${first.startLineNumber}, kolom ${first.startColumn}: ${first.message}`, first.startLineNumber, 'monaco');
    } else if (diagnosticSource === 'monaco') {
        setDiagnostic('', null, '');
    }
}

function getEditorErrors() {
    const model = editor.getModel();
    if (!model) return [];

    return monaco.editor.getModelMarkers({ resource: model.uri })
        .filter((marker) => marker.severity === monaco.MarkerSeverity.Error)
        .sort((left, right) => left.startLineNumber - right.startLineNumber);
}

function blockRunOnEditorErrors() {
    const first = getEditorErrors()[0];
    if (!first) return false;

    const message = `Baris ${first.startLineNumber}, kolom ${first.startColumn}: ${first.message}`;
    setDiagnostic(message, first.startLineNumber, 'monaco');
    setNotice('Kode belum dijalankan. Perbaiki error sintaks yang ditandai terlebih dahulu.', true);
    invalidatePreview();
    setOutput(`Kode tidak dijalankan karena ada error sintaks:\n${message}`);

    return true;
}

function formatErrorOutput(message, line = null, heading = 'Error saat menjalankan kode.') {
    if (!Number.isInteger(line) || line < 1) {
        return `${heading}\n${message}`;
    }

    const sourceLine = editor.getValue().split(/\r?\n/)[line - 1];
    return [
        `${heading} Baris ${line}:`,
        message,
        sourceLine === undefined ? '' : `${line} | ${sourceLine}`,
    ].filter(Boolean).join('\n');
}

const sandboxDocument = `<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Security-Policy" content="default-src 'none'; script-src 'unsafe-inline'; style-src 'unsafe-inline'; img-src data: blob:; media-src data: blob:; font-src data:; connect-src 'none'; form-action 'none'; base-uri 'none'; object-src 'none'; frame-src 'none'">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>body{font:16px system-ui,sans-serif;padding:1.5rem;color:#1f2937}pre{white-space:pre-wrap;overflow-wrap:anywhere}</style>
</head>
<body>
<script>
(() => {
    let token = '';
    let executionFailed = false;
    let pendingScripts = 0;
    let scriptsScheduled = false;
    let currentLanguage = '';
    const send = (payload) => {
        if (token) parent.postMessage({ ...payload, token }, '*');
    };
    const maybeComplete = () => {
        if (scriptsScheduled && pendingScripts === 0) completeIfSuccessful();
    };
    const completeIfSuccessful = () => {
        window.setTimeout(() => {
            if (executionFailed) return;

            const hasVisibleText = Boolean(document.body.innerText.trim());
            const hasVisualMedia = Boolean(document.body.querySelector('img,svg,canvas,video,audio,iframe,object,embed'));
            if (currentLanguage === 'html' && !hasVisibleText && !hasVisualMedia) {
                executionFailed = true;
                send({
                    type: 'empty-preview',
                    text: 'Preview kosong: tidak ada teks atau elemen visual yang dapat ditampilkan. Periksa kembali isi HTML.',
                });
                return;
            }

            send({ type: 'complete' });
        }, 0);
    };
    const appendScript = (script, source) => {
        let settled = false;
        pendingScripts += 1;
        const settle = () => {
            if (settled) return;
            settled = true;
            pendingScripts -= 1;
            maybeComplete();
        };
        script.addEventListener('load', settle, { once: true });
        script.addEventListener('error', () => {
            executionFailed = true;
            send({ type: 'error', text: 'Skrip gagal diproses oleh browser.' });
            settle();
        }, { once: true });
        script.textContent = source;
        document.body.append(script);
    };
    const stringify = (value) => {
        if (typeof value === 'string') return value;
        try { return JSON.stringify(value) ?? String(value); } catch { return String(value); }
    };
    for (const level of ['log', 'info', 'warn', 'error']) {
        const original = console[level].bind(console);
        console[level] = (...values) => {
            if (level === 'error') executionFailed = true;
            send({ type: 'output', level, text: values.map(stringify).join(' ') });
            original(...values);
        };
    }
    window.addEventListener('error', (event) => {
        executionFailed = true;
        event.preventDefault();
        send({ type: 'error', text: event.message || 'JavaScript mengalami error.', line: event.lineno || null });
    });
    window.addEventListener('unhandledrejection', (event) => {
        executionFailed = true;
        send({ type: 'error', text: stringify(event.reason), line: null });
    });
    document.addEventListener('submit', (event) => {
        event.preventDefault();
        const formData = new FormData(event.target);
        const fields = [...formData.entries()]
            .map(([name, value]) => \`\${name}: \${value instanceof File ? value.name : value}\`)
            .join('\\n');
        send({
            type: 'form',
            text: fields
                ? \`Form dikirim dalam sandbox (tidak dikirim ke server):\\n\${fields}\`
                : 'Form dikirim dalam sandbox (tidak dikirim ke server).',
        });
    });
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');
        if (!link || link.hash) return;

        event.preventDefault();
        send({ type: 'output', level: 'info', text: 'Navigasi keluar dinonaktifkan di preview sandbox.' });
    });
    window.addEventListener('message', (event) => {
        if (event.source !== parent || !event.data || event.data.type !== 'run') return;
        token = event.data.token;
        const code = String(event.data.code || '');
        const language = event.data.language;
        currentLanguage = language;

        if (language === 'html') {
            const htmlDocument = new DOMParser().parseFromString(code, 'text/html');
            document.documentElement.lang = htmlDocument.documentElement.lang || 'id';
            document.title = htmlDocument.title || 'Pratinjau HTML';
            htmlDocument.head.querySelectorAll('style, link[rel="stylesheet"]').forEach((element) => {
                document.head.append(element.cloneNode(true));
            });
            document.body.innerHTML = htmlDocument.body.innerHTML;
            scriptsScheduled = false;
            document.querySelectorAll('script:not([src])').forEach((oldScript) => {
                const script = document.createElement('script');
                for (const attribute of oldScript.attributes) {
                    script.setAttribute(attribute.name, attribute.value);
                }
                pendingScripts += 1;
                let settled = false;
                const settle = () => {
                    if (settled) return;
                    settled = true;
                    pendingScripts -= 1;
                    maybeComplete();
                };
                script.addEventListener('load', settle, { once: true });
                script.addEventListener('error', () => {
                    executionFailed = true;
                    send({ type: 'error', text: 'Skrip HTML gagal diproses oleh browser.' });
                    settle();
                }, { once: true });
                script.textContent = oldScript.textContent;
                oldScript.replaceWith(script);
            });
            scriptsScheduled = true;
            maybeComplete();
            return;
        }

        if (language === 'css') {
            document.body.innerHTML = '<main><h1>Pratinjau CSS</h1><p>Ubah gaya elemen ini melalui editor.</p><button>Tombol contoh</button></main>';
            const style = document.createElement('style');
            style.textContent = code;
            document.head.append(style);
            completeIfSuccessful();
            return;
        }

        document.body.innerHTML = '<main><h1>Pratinjau JavaScript</h1><button id="demo">Klik saya</button><p id="output"></p><pre id="console-output"></pre></main>';
        const script = document.createElement('script');
        scriptsScheduled = true;
        appendScript(script, code);
    });
})();
<\/script>
</body>
</html>`;

function runWebCode() {
    const code = editor.getValue();

    if (!code.trim()) {
        showEmptyCodeState();
        return;
    }

    const token = createRunToken();
    setNotice('', false);
    setOutput('');
    previewPanel.classList.remove('d-none');
    preview.dataset.pendingToken = token;
    preview.dataset.runToken = token;
    preview.onload = () => {
        preview.contentWindow?.postMessage({
            type: 'run',
            token,
            language,
            code,
        }, '*');
    };
    preview.srcdoc = sandboxDocument;
}

window.addEventListener('message', (event) => {
    if (event.source !== preview.contentWindow || !event.data || event.data.token !== preview.dataset.runToken) return;
    if (event.data.type === 'output') {
        if (event.data.level === 'error') removeSuccessStatus();
        if (event.data.level === 'error') {
            setDiagnostic(String(event.data.text || 'JavaScript melaporkan error.'), null, 'sandbox');
            appendOutput(formatErrorOutput(String(event.data.text || 'JavaScript melaporkan error.')));
        } else {
            appendOutput(event.data.text);
        }
    } else if (event.data.type === 'form') {
        appendOutput(String(event.data.text || 'Form dikirim dalam sandbox.'));
    } else if (event.data.type === 'empty-preview') {
        const message = String(event.data.text || 'Preview kosong.');
        setNotice(message, true);
        appendOutput(message);
    } else if (event.data.type === 'complete') {
        if (runnerOutput.dataset.hasOutput !== 'true') {
            setOutput('Program berjalan dengan sukses.');
        }
    } else if (event.data.type === 'error') {
        const message = String(event.data.text || 'JavaScript mengalami error.').slice(0, 2000);
        const line = language === 'html' ? null : Number.isInteger(event.data.line) ? event.data.line : null;
        if (diagnosticSource !== 'monaco') {
            setDiagnostic(message, line, 'sandbox');
        }
        removeSuccessStatus();
        appendOutput(formatErrorOutput(message, line));
    }
});

preview.addEventListener('load', () => {
    preview.dataset.runToken = preview.dataset.pendingToken || '';
});

editor.onDidChangeModelContent(() => {
    const code = editor.getValue();
    drafts[language] = code;
    resetAssistance();
    setNotice('', false);
    invalidatePreview();
    setOutput(code.trim()
        ? 'Kode berubah. Jalankan ulang untuk memperbarui preview dan output.'
        : 'Editor kosong. Tulis kode lalu tekan Jalankan.');
    window.setTimeout(updateMonacoDiagnostics, 100);
});

monaco.editor.onDidChangeMarkers((resources) => {
    if (resources.some((resource) => resource.toString() === editor.getModel()?.uri.toString())) {
        updateMonacoDiagnostics();
    }
});

languageSelect.addEventListener('change', () => {
    drafts[language] = editor.getValue();
    language = languageSelect.value;
    monaco.editor.setModelLanguage(editor.getModel(), monacoLanguageIds[language] || language);
    editor.setValue(drafts[language]);
    editorLanguageLabel.textContent = languageNames[language];
    updateLanguageGuide();
    resetAssistance();
    setNotice('', false);
    setOutput('');
    invalidatePreview();
    window.setTimeout(updateMonacoDiagnostics, 100);
});

runButton.addEventListener('click', async () => {
    if (!editor.getValue().trim()) {
        showEmptyCodeState();
        return;
    }

    if (language === 'html') {
        const htmlError = validateHtmlStructure(editor.getValue());
        if (htmlError) {
            setDiagnostic(htmlError.message, htmlError.line, 'html');
            setNotice('HTML belum dijalankan. Perbaiki struktur yang ditandai terlebih dahulu.', true);
            invalidatePreview();
            setOutput(formatErrorOutput(
                htmlError.message,
                htmlError.line,
                'Kode HTML tidak dijalankan karena strukturnya belum lengkap.',
            ));
            return;
        }
    }

    if (blockRunOnEditorErrors()) return;

    if (browserLanguages.includes(language)) {
        runWebCode();
        return;
    }

    runButton.disabled = true;
    runButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>Menjalankan';
    setNotice('', false);
    setOutput('');
    invalidatePreview();

    try {
        const response = await fetch(runButton.dataset.runUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ language, code: editor.getValue() }),
        });
        const data = await response.json();

        if (!response.ok) {
            setNotice(data.message || `Runner ${languageNames[language]} belum tersedia.`);
            if (data.status !== 'unavailable') {
                const error = data.stderr || data.message || 'Kode gagal dijalankan.';
                const line = getErrorLine(error);
                setDiagnostic(error, line, 'runner');
                setOutput(formatErrorOutput(error, line));
            }
            return;
        }

        let output = [data.stdout, data.stderr].filter(Boolean).join('\n');
        if (data.status === 'error' || data.stderr) {
            const error = data.stderr || 'Runner melaporkan error saat eksekusi.';
            const line = getErrorLine(error);
            setDiagnostic(error, line, 'runner');
            output = [data.stdout, formatErrorOutput(error, line)].filter(Boolean).join('\n');
        } else {
            setDiagnostic('', null, '');
        }
        setOutput(`${output || '(Program selesai tanpa output)'}${data.output_truncated ? '\n\n[Output dipotong agar tetap aman.]' : ''}`);
    } catch {
        setNotice('Tidak dapat menghubungi runner. Periksa koneksi dan layanan Docker server.');
    } finally {
        runButton.disabled = false;
        runButton.innerHTML = '<i class="bi bi-play-fill me-1"></i>Jalankan';
    }
});

document.querySelectorAll('.editor-section-nav a').forEach((link) => {
    link.addEventListener('click', () => {
        document.querySelectorAll('.editor-section-nav a').forEach((item) => {
            item.classList.remove('is-active');
            item.removeAttribute('aria-current');
        });
        link.classList.add('is-active');
        link.setAttribute('aria-current', 'location');
    });
});

resetButton.addEventListener('click', () => {
    editor.setValue(examples[language]);
    drafts[language] = examples[language];
    resetAssistance();
    setNotice('', false);
    invalidatePreview();
    setOutput('');
});

copyButton.addEventListener('click', async () => {
    try {
        await navigator.clipboard.writeText(editor.getValue());
        setNotice('Kode berhasil disalin.', true);
    } catch {
        setNotice('Clipboard tidak tersedia. Pilih kode lalu salin secara manual.', true);
    }
});

clearOutputButton.addEventListener('click', () => {
    setOutput('');
    setNotice('', false);
});

downloadButton.addEventListener('click', () => {
    const url = URL.createObjectURL(new Blob([editor.getValue()], { type: 'text/plain' }));
    const anchor = document.createElement('a');
    anchor.href = url;
    anchor.download = `codeacademy-code.${languageExtensions[language]}`;
    anchor.click();
    window.setTimeout(() => URL.revokeObjectURL(url), 1000);
});

clueButton.addEventListener('click', async () => {
    clueButton.disabled = true;
    clueButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>Mencari clue';

    try {
        const response = await fetch(clueButton.dataset.clueUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                language,
                code: editor.getValue(),
                diagnostic,
                line: diagnosticLine,
            }),
        });
        const data = await response.json();
        updateQuota(data);

        if (data.status === 'context_exhausted') {
            contextCluesUsed = data.context_clues_used || 3;
            clueTitle.textContent = 'Petunjuk untuk error ini sudah lengkap';
            clueText.textContent = 'Ubah kode atau jalankan ulang agar sistem memeriksa kondisi yang baru.';
            cluePanel.classList.remove('d-none');
            return;
        }

        if (!response.ok) {
            clueTitle.textContent = data.status === 'quota_exceeded' ? 'Kuota clue bulan ini habis' : 'Clue belum dapat dimuat';
            clueText.textContent = data.message || 'Periksa koneksi lalu coba kembali.';
            cluePanel.classList.remove('d-none');
            return;
        }

        contextCluesUsed = data.context_clues_used;
        clueTitle.textContent = `${data.title} · clue ${contextCluesUsed} dari ${data.context_limit}`;
        clueText.textContent = data.clue;
        cluePanel.classList.remove('d-none');
    } catch {
        clueTitle.textContent = 'Clue belum dapat dimuat';
        clueText.textContent = 'Tidak dapat menghubungi layanan clue. Periksa koneksi lalu coba kembali.';
        cluePanel.classList.remove('d-none');
    } finally {
        clueButton.innerHTML = '<i class="bi bi-lightbulb me-1"></i>Minta clue';
        updateClueButton();
    }
});

updateQuota();
editorLanguageLabel.textContent = languageNames[language];
updateLanguageGuide();
setTimeout(updateMonacoDiagnostics, 100);
