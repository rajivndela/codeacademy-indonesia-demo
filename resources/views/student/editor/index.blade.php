<x-app-layout>
    <div class="code-editor-page">
        <aside class="editor-sidebar" aria-label="Navigasi ruang praktik">
            <a href="{{ route('student.dashboard') }}" class="editor-back-link">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Kembali ke dashboard
            </a>

            <section class="editor-course-card">
                <div class="editor-course-icon"><i class="bi bi-code-square" aria-hidden="true"></i></div>
                <div>
                    <strong>Code Editor</strong>
                    <span>Sandbox belajar mandiri</span>
                </div>
                <div class="editor-course-progress">
                    <span><i class="bi bi-play-circle-fill" aria-hidden="true"></i> Mode praktik</span>
                </div>
            </section>

            <h2 class="editor-sidebar-heading">Alur praktik</h2>
            <ol class="editor-steps">
                <li class="is-current"><span>1</span><div><strong>Pilih bahasa</strong><small>Fokus pada satu bahasa</small></div></li>
                <li><span>2</span><div><strong>Tulis kode</strong><small>Mulai dari contoh</small></div></li>
                <li><span>3</span><div><strong>Jalankan & perbaiki</strong><small>Gunakan hasil dan clue</small></div></li>
            </ol>

            <a class="editor-sidebar-link" href="{{ route('courses.index') }}">
                <i class="bi bi-journals" aria-hidden="true"></i>
                Jelajahi kursus
                <i class="bi bi-arrow-up-right ms-auto" aria-hidden="true"></i>
            </a>

            @if($quota['limit'] === 3)
                <section class="editor-premium-card">
                    <i class="bi bi-lightning-charge-fill" aria-hidden="true"></i>
                    <h2>Butuh lebih banyak bantuan?</h2>
                    <p>Paket Premium menyediakan hingga 50 clue per bulan. Paket tahunan mendapatkan clue tanpa batas.</p>
                    <a href="{{ route('student.premium.index') }}" class="btn btn-success btn-sm">
                        Lihat paket Premium <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                    </a>
                </section>
            @endif
        </aside>

        <main class="editor-main">
            <nav class="editor-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('student.dashboard') }}"><i class="bi bi-house-fill" aria-hidden="true"></i> Belajar</a>
                <i class="bi bi-chevron-right" aria-hidden="true"></i>
                <span>Code Editor</span>
                <i class="bi bi-chevron-right" aria-hidden="true"></i>
                <span class="text-success">Sandbox</span>
            </nav>

            <header class="editor-page-heading">
                <div class="editor-heading-copy">
                    <span class="editor-eyebrow"><i class="bi bi-play-circle-fill" aria-hidden="true"></i> Ruang praktik interaktif</span>
                    <h1>Belajar dengan menulis kode</h1>
                    <p>Eksperimen, jalankan program, lalu gunakan diagnostik untuk memperbaiki kesalahan.</p>
                </div>
                <div class="editor-heading-badges">
                    <span><i class="bi bi-shield-check" aria-hidden="true"></i> Sandbox</span>
                    <span><i class="bi bi-lightbulb" aria-hidden="true"></i>
                        @if($quota['limit'] === null)
                            Clue tanpa batas
                        @else
                            {{ $quota['remaining'] }} clue tersisa
                        @endif
                    </span>
                </div>
            </header>

            <nav class="editor-section-nav" aria-label="Bagian ruang praktik">
                <a href="#editorGuide" class="is-active" aria-current="location"><i class="bi bi-book-half" aria-hidden="true"></i> Materi</a>
                <a href="#practiceChallenge"><i class="bi bi-braces-asterisk" aria-hidden="true"></i> Latihan</a>
                <a href="#diagnosticStatus"><i class="bi bi-bug" aria-hidden="true"></i> Diagnostik</a>
                <a href="#editorReference"><i class="bi bi-journal-bookmark" aria-hidden="true"></i> Referensi</a>
            </nav>

            <div class="editor-learning-grid">
                <section class="editor-guide-panel" id="editorGuide">
                    <h2><i class="bi bi-journal-text" aria-hidden="true"></i> Penjelasan materi</h2>
                    <span class="editor-guide-language" id="editorGuideTitle">Dasar HTML</span>
                    <p id="editorGuideText">HTML menyusun struktur halaman. Mulai dengan elemen semantik, lalu jalankan contoh untuk melihat hasilnya di pratinjau.</p>

                    <div class="editor-concept-card" aria-label="Alur kerja editor">
                        <div><i class="bi bi-pencil-square" aria-hidden="true"></i><span>Tulis</span></div>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        <div><i class="bi bi-play-circle" aria-hidden="true"></i><span>Jalankan</span></div>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        <div><i class="bi bi-wrench-adjustable-circle" aria-hidden="true"></i><span>Perbaiki</span></div>
                    </div>

                    <h3><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Cara menggunakan</h3>
                    <ul class="editor-guide-list">
                        <li><i class="bi bi-circle-fill" aria-hidden="true"></i><span>Pilih satu bahasa dari menu editor.</span></li>
                        <li><i class="bi bi-circle-fill" aria-hidden="true"></i><span>Ubah contoh dan perhatikan penanda error.</span></li>
                        <li><i class="bi bi-circle-fill" aria-hidden="true"></i><span>Klik Jalankan untuk melihat preview atau output.</span></li>
                    </ul>

                    <section class="editor-clue-card" aria-labelledby="editorClueHeading">
                        <h3 id="editorClueHeading"><i class="bi bi-lightbulb-fill" aria-hidden="true"></i> Clue</h3>
                        <p>Jika ada error, baca pesan diagnostik dan cek baris yang ditandai sebelum meminta petunjuk.</p>
                        <button id="requestClue" class="btn btn-outline-success btn-sm"
                                data-clue-url="{{ route('student.editor.clue') }}">
                            <i class="bi bi-lightbulb me-1" aria-hidden="true"></i>Minta clue
                        </button>
                        <span id="clueQuota"
                              class="editor-clue-quota"
                              data-limit="{{ $quota['limit'] ?? '' }}"
                              data-used="{{ $quota['used'] }}">
                            @if($quota['limit'] === null)
                                Clue tanpa batas · {{ $quota['used'] }} digunakan bulan ini
                            @else
                                {{ $quota['remaining'] }} clue tersisa bulan ini
                            @endif
                        </span>
                        <div id="cluePanel" class="code-clue-panel mt-3 d-none" role="status" aria-live="polite">
                            <strong id="clueTitle" class="text-success d-block mb-1"></strong>
                            <span id="clueText"></span>
                        </div>
                    </section>
                </section>

                <section class="editor-workbench" aria-label="Workspace kode">
                    <div class="editor-workbench-toolbar">
                        <label class="editor-language-control" for="language">
                            <i id="editorLanguageIcon" class="bi bi-filetype-html" aria-hidden="true"></i>
                            <span class="visually-hidden">Bahasa pemrograman</span>
                            <select id="language" class="form-select code-language-select" aria-label="Pilih bahasa pemrograman">
                                <option value="html">HTML</option>
                                <option value="css">CSS</option>
                                <option value="javascript">JavaScript</option>
                                <option value="php">PHP</option>
                                <option value="python">Python</option>
                                <option value="typescript">TypeScript</option>
                                <option value="sql">SQL (MySQL)</option>
                                <option value="bash">Bash</option>
                                <option value="dart">Dart</option>
                            </select>
                        </label>
                        <div class="editor-toolbar-actions">
                            <button id="runCode" class="btn btn-success btn-sm" data-run-url="{{ route('student.editor.run') }}">
                                <i class="bi bi-play-fill me-1" aria-hidden="true"></i>Jalankan
                            </button>
                            <button id="resetCode" class="btn btn-outline-light btn-sm" title="Kembalikan contoh awal">
                                <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i><span class="visually-hidden">Reset</span>
                            </button>
                            <button id="copyCode" class="btn btn-outline-light btn-sm" title="Salin kode">
                                <i class="bi bi-copy" aria-hidden="true"></i><span class="visually-hidden">Salin</span>
                            </button>
                            <button id="downloadCode" class="btn btn-outline-light btn-sm" title="Unduh kode">
                                <i class="bi bi-download" aria-hidden="true"></i><span class="visually-hidden">Unduh</span>
                            </button>
                        </div>
                    </div>

                    <div class="editor-workbench-columns">
                        <section class="editor-code-pane" aria-label="Editor kode">
                            <div class="editor-pane-heading">
                                <span><i class="bi bi-code-slash text-success" aria-hidden="true"></i> <span id="editorLanguageLabel">HTML</span></span>
                                <span class="editor-engine-status"><i class="bi bi-circle-fill" aria-hidden="true"></i> Monaco</span>
                            </div>
                            <div id="codeEditor" class="code-editor-surface" aria-label="Editor kode"></div>
                        </section>

                        <section id="previewPanel" class="editor-preview-pane d-none" aria-label="Live Preview">
                            <div class="editor-pane-heading">
                                <span><i class="bi bi-eye-fill" aria-hidden="true"></i> Live Preview</span>
                                <span class="editor-preview-address"><i class="bi bi-globe2" aria-hidden="true"></i> preview.sandbox.local</span>
                            </div>
                            <iframe id="preview" title="Pratinjau kode dalam sandbox"
                                    class="code-preview-frame border-0"
                                    sandbox="allow-scripts"
                                    referrerpolicy="no-referrer"></iframe>
                        </section>
                    </div>

                    <div id="diagnosticStatus" class="code-diagnostic" role="status" aria-live="polite">
                        Belum ada diagnostik dari editor atau runner. Jalankan kode dan periksa hasilnya.
                    </div>

                    <section class="editor-console" aria-labelledby="editorConsoleHeading">
                        <div class="editor-console-heading">
                            <h2 id="editorConsoleHeading"><i class="bi bi-terminal" aria-hidden="true"></i> Output Console</h2>
                            <button id="clearOutput" class="btn btn-sm btn-outline-light">
                                <i class="bi bi-trash3 me-1" aria-hidden="true"></i>Bersihkan
                            </button>
                        </div>
                        <div id="runnerNotice" class="alert alert-warning d-none mb-2" role="status"></div>
                        <pre id="runnerOutput" class="code-runner-output" aria-live="polite">Output program akan muncul di sini setelah kode dijalankan.</pre>
                        <p class="editor-runner-note"><i class="bi bi-info-circle" aria-hidden="true"></i> HTML, CSS, dan JavaScript berjalan di preview browser. Eksekusi PHP, Python, TypeScript, SQL, Bash, dan Dart dinonaktifkan pada demo publik.</p>
                    </section>
                </section>
            </div>

            <section class="editor-practice-card" id="practiceChallenge">
                <div class="editor-practice-icon"><i class="bi bi-braces" aria-hidden="true"></i></div>
                <div class="editor-practice-copy">
                    <h2>Latihan praktik</h2>
                    <p id="editorPracticeText">Buat halaman sederhana dengan judul dan paragraf, lalu jalankan untuk melihat hasilnya.</p>
                </div>
                <span class="editor-difficulty"><i class="bi bi-bar-chart-fill" aria-hidden="true"></i> Pemula</span>
                <a href="#codeEditor" class="btn btn-success">
                    Mulai latihan <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                </a>
            </section>

            <a id="editorReference" class="editor-reference-link" href="https://developer.mozilla.org/id/docs/Web/HTML" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                <span id="editorReferenceText">Dokumentasi resmi HTML</span>
            </a>
        </main>
    </div>
    @vite('resources/js/code-editor.js')
</x-app-layout>
