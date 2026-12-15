import * as monaco from 'monaco-editor';

globalThis.MonacoEnvironment = {
    getWorker(_workerId, label) {
        const workers = {
            json: '/monaco/json.worker.js',
            css: '/monaco/css.worker.js',
            html: '/monaco/html.worker.js',
            typescript: '/monaco/ts.worker.js',
            javascript: '/monaco/ts.worker.js',
        };
        return new Worker(workers[label] || '/monaco/editor.worker.js');
    },
};

const languageAliases = {
    html: 'html',
    css: 'css',
    javascript: 'javascript',
    php: 'php',
    python: 'python',
    typescript: 'typescript',
    sql: 'sql',
    dart: 'dart',
    bash: 'shell',
};

document.querySelectorAll('.exercise-form').forEach((form) => {
    const source = form.querySelector('.exercise-code-source');
    const language = form.dataset.language;
    const output = form.querySelector('.exercise-output');
    const preview = form.querySelector('.exercise-preview');
    const runButton = form.querySelector('.exercise-run');
    const resetButton = form.querySelector('.exercise-reset');
    const runnableLanguages = ['html', 'css', 'javascript', 'php', 'python'];
    runButton.hidden = !runnableLanguages.includes(language);

    const editor = monaco.editor.create(form.querySelector('.exercise-editor'), {
        value: source.value,
        language: languageAliases[language],
        theme: 'vs-dark',
        automaticLayout: true,
        minimap: { enabled: false },
        scrollBeyondLastLine: false,
    });

    editor.onDidChangeModelContent(() => {
        source.value = editor.getValue();
    });

    form.addEventListener('submit', () => {
        source.value = editor.getValue();
    });

    runButton.addEventListener('click', async () => {
        const code = editor.getValue();
        output.classList.add('d-none');
        preview.classList.add('d-none');

        if (language === 'html') {
            preview.srcdoc = code;
            preview.classList.remove('d-none');
            return;
        }

        if (language === 'css' || language === 'javascript') {
            const safeScript = code.replace(/<\/script/gi, '<\\/script');
            const script = language === 'javascript'
                ? `<script>const log=console.log.bind(console);console.log=(...values)=>{document.querySelector('#console').textContent+=values.map(String).join(' ')+'\\n';log(...values)};${safeScript}<\/script>`
                : '';
            const style = language === 'css' ? `<style>${code}</style>` : '';
            preview.srcdoc = `<!doctype html><html><head><meta charset="utf-8">${style}</head><body><main>Pratinjau latihan</main><pre id="console"></pre>${script}</body></html>`;
            preview.classList.remove('d-none');
            return;
        }

        runButton.disabled = true;
        runButton.textContent = 'Menjalankan...';
        try {
            const response = await fetch(form.dataset.runUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ code }),
            });
            const result = await response.json();
            output.textContent = [
                result.message,
                result.stdout,
                result.stderr,
            ].filter(Boolean).join('\n') || '(Tidak ada output)';
            output.classList.remove('d-none');
        } catch {
            output.textContent = 'Runner tidak dapat dihubungi. Periksa konfigurasi Docker dan coba kembali.';
            output.classList.remove('d-none');
        } finally {
            runButton.disabled = false;
            runButton.textContent = 'Run / Preview';
        }
    });

    resetButton.addEventListener('click', () => {
        editor.setValue(source.defaultValue);
        source.value = source.defaultValue;
        output.classList.add('d-none');
        preview.classList.add('d-none');
    });
});

document.querySelectorAll('video[data-progress-url]').forEach((video) => {
    const notice = document.getElementById('videoProgressNotice');
    let lastSavedSecond = -10;
    let restored = false;

    video.addEventListener('loadedmetadata', () => {
        if (restored) return;
        restored = true;
        const position = Number(video.dataset.resumeSeconds);
        if (Number.isFinite(position) && position > 0 && position < video.duration - 2) {
            video.currentTime = position;
        }
    });

    video.addEventListener('timeupdate', async () => {
        const position = Math.floor(video.currentTime);
        if (position < 1 || position - lastSavedSecond < 10) return;
        lastSavedSecond = position;

        try {
            const response = await fetch(video.dataset.progressUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ position_seconds: position }),
            });
            if (!response.ok) throw new Error('Progress tontonan gagal disimpan.');
            notice.textContent = '';
        } catch {
            notice.textContent = 'Progres tontonan belum tersimpan. Periksa koneksi sebelum menutup halaman.';
            lastSavedSecond = position - 10;
        }
    });
});
