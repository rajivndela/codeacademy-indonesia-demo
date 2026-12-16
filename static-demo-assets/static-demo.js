const __vite__mapDeps=(i,m=__vite__mapDeps,d=(m.f||(m.f=["./chunks/editor.api-CkPZpDt_.js","./assets/editor.css","./chunks/register-DZ1yAAgY.js","./chunks/_.contribution-D6yrhZEx.js","./chunks/register-BIE3DGAs.js","./chunks/register-bTnBWODg.js","./chunks/register-CbuyG0CG.js","./chunks/register-DbXYczrH.js","./chunks/register-C2LRTaHk.js","./chunks/register-CsqP5kvf.js","./chunks/register-Bowbfgw4.js","./chunks/register-CJK2I1Rb.js"])))=>i.map(i=>d[i]);
const X="modulepreload",ee=function(t,e){return new URL(t,e).href},G={},$=function(e,a,s){let i=Promise.resolve();if(a&&a.length>0){let d=function(l){return Promise.all(l.map(p=>Promise.resolve(p).then(g=>({status:"fulfilled",value:g}),g=>({status:"rejected",reason:g}))))};const n=document.getElementsByTagName("link"),c=document.querySelector("meta[property=csp-nonce]"),u=(c==null?void 0:c.nonce)||(c==null?void 0:c.getAttribute("nonce"));i=d(a.map(l=>{if(l=ee(l,s),l in G)return;G[l]=!0;const p=l.endsWith(".css"),g=p?'[rel="stylesheet"]':"";if(!!s)for(let S=n.length-1;S>=0;S--){const O=n[S];if(O.href===l&&(!p||O.rel==="stylesheet"))return}else if(document.querySelector(`link[href="${l}"]${g}`))return;const v=document.createElement("link");if(v.rel=p?"stylesheet":X,p||(v.as="script"),v.crossOrigin="",v.href=l,u&&v.setAttribute("nonce",u),document.head.appendChild(v),p)return new Promise((S,O)=>{v.addEventListener("load",S),v.addEventListener("error",()=>O(new Error(`Unable to preload CSS for ${l}`)))})}))}function o(d){const n=new Event("vite:preloadError",{cancelable:!0});if(n.payload=d,window.dispatchEvent(n),!n.defaultPrevented)throw d}return i.then(d=>{for(const n of d||[])n.status==="rejected"&&o(n.reason);return e().catch(o)})},F=new Set(["area","base","br","col","embed","hr","img","input","link","meta","param","source","track","wbr"]);function te(t,e){return t.slice(0,e).split(/\r\n|\r|\n/).length}function Q(t,e){let a="";for(let s=e;s<t.length;s+=1){const i=t[s];if(a)i===a&&(a="");else if(i==='"'||i==="'")a=i;else if(i===">")return s}return-1}function k(t,e,a){return{message:t,line:te(e,a)}}function ae(t){const e=[];let a=0;for(;a<t.length;){if(t.startsWith("<!--",a)){const p=t.indexOf("-->",a+4);if(p===-1)return k("Komentar HTML belum ditutup dengan -->.",t,a);a=p+3;continue}if(t[a]!=="<"){a+=1;continue}if(t[a+1]==="!"||t[a+1]==="?"){const p=Q(t,a+2);if(p===-1)return k("Deklarasi HTML belum ditutup dengan >.",t,a);a=p+1;continue}const i=t[a+1]==="/",o=a+(i?2:1),d=/^[A-Za-z][A-Za-z0-9:-]*/.exec(t.slice(o));if(!d){if(i)return k("Tag penutup HTML tidak lengkap.",t,a);a+=1;continue}const n=d[0].toLowerCase(),c=Q(t,o+d[0].length);if(c===-1)return k(`Tag ${i?"penutup":"pembuka"} <${n}> belum lengkap; tambahkan >.`,t,a);const u=t.slice(o+d[0].length,c).trim();if(i){if(u)return k(`Tag penutup </${n}> memiliki isi yang tidak valid.`,t,a);if(F.has(n))return k(`Elemen <${n}> tidak memiliki tag penutup.`,t,a);const p=e.at(-1);if((p==null?void 0:p.name)!==n)return e.findLast(y=>y.name===n)?k(`Tag <${p.name}> harus ditutup sebelum </${n}>.`,t,a):k(`Tag penutup </${n}> tidak memiliki tag pembuka yang cocok.`,t,a);e.pop(),a=c+1;continue}const l=/\/\s*$/.test(u);if(F.has(n)){a=c+1;continue}if(l)return k(`Tag <${n}/> tidak dapat menutup dirinya sendiri di HTML; gunakan </${n}>.`,t,a);if(e.push({name:n,index:a}),a=c+1,n==="script"||n==="style"){const p=new RegExp(`<\\/\\s*${n}\\s*>`,"ig");p.lastIndex=a;const g=p.exec(t);if(!g)return k(`Tag <${n}> belum ditutup.`,t,e.at(-1).index);a=g.index}}const s=e.at(-1);return s?k(`Tag <${s.name}> belum ditutup.`,t,s.index):null}const Z="codeacademy-static-demo-v1",D={completedLessons:["html-fundamental-dari-nol:0"],quizResults:{},editorDrafts:{},activeLanguage:"html"},b={html:{label:"HTML",extension:"html",example:`<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Belajar HTML</title>
</head>
<body>
  <main>
    <h1>Halo Dunia</h1>
    <p>Belajar HTML bersama CodeAcademy.</p>
  </main>
</body>
</html>`},css:{label:"CSS",extension:"css",example:`:root {
  font-family: system-ui, sans-serif;
  color: #17351f;
}

body {
  margin: 0;
  padding: 2rem;
  background: #f0fff2;
}

h1 {
  color: #247a27;
}`},javascript:{label:"JavaScript",extension:"js",example:`function main() {
  const courses = ['HTML', 'CSS', 'JavaScript'];
  console.log('Belajar coding bersama Siswa Demo');
  courses.forEach((course, index) => {
    console.log(\`\${index + 1}. \${course}\`);
  });
}

main();`},php:{label:"PHP",extension:"php",example:`<?php
declare(strict_types=1);

function main(): void
{
    $message = 'Halo dari PHP';
    echo $message . PHP_EOL;
}

main();`},python:{label:"Python",extension:"py",example:`def main() -> None:
    courses = ["HTML", "CSS", "Python"]
    for index, course in enumerate(courses, start=1):
        print(f"{index}. {course}")


if __name__ == "__main__":
    main()`},typescript:{label:"TypeScript",extension:"ts",example:`interface Lesson {
  title: string;
  durationMinutes: number;
}

function describeLesson(lesson: Lesson): string {
  return \`\${lesson.title} · \${lesson.durationMinutes} menit\`;
}

console.log(describeLesson({ title: 'Belajar TypeScript', durationMinutes: 30 }));`},sql:{label:"SQL (MySQL)",extension:"sql",example:`CREATE TABLE lessons (
  id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(100) NOT NULL
);

INSERT INTO lessons (title) VALUES ('Belajar SQL');
SELECT id, title FROM lessons ORDER BY id;`},bash:{label:"Bash",extension:"sh",monacoLanguage:"shell",example:`#!/usr/bin/env bash
set -euo pipefail

student='Siswa Demo'
courses=('HTML' 'CSS' 'JavaScript')
printf 'Halo, %s!\\n' "$student"
for course in "\${courses[@]}"; do
  printf 'Materi: %s\\n' "$course"
done`},dart:{label:"Dart",extension:"dart",example:`void main() {
  final student = 'Siswa Demo';
  final courses = ['Dart', 'Flutter'];

  print('Halo, $student!');
  for (final course in courses) {
    print('Materi: $course');
  }
}`}},P=new Set(["html","css","javascript"]),J=2500;function ne(){const t=localStorage.getItem(Z);if(!t)return structuredClone(D);try{const e=JSON.parse(t),a=e.editorDrafts&&typeof e.editorDrafts=="object"?Object.fromEntries(Object.entries(e.editorDrafts).filter(([s,i])=>Object.hasOwn(b,s)&&typeof i=="string")):{};return{completedLessons:Array.isArray(e.completedLessons)?e.completedLessons.filter(s=>typeof s=="string"):[...D.completedLessons],quizResults:e.quizResults&&typeof e.quizResults=="object"?e.quizResults:{},editorDrafts:a,activeLanguage:Object.hasOwn(b,e.activeLanguage)?e.activeLanguage:"html"}}catch(e){return console.error("Data progres demo tidak dapat dibaca; progres awal digunakan.",e),structuredClone(D)}}let m=ne(),f=[],j=null,z=null,h=null,x=new Map,T=null,U=null,C=null,M=null,I=null;function w(){localStorage.setItem(Z,JSON.stringify(m))}function r(t){return String(t??"").replace(/[&<>"']/g,e=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"})[e])}function R(t){return t.modules.flatMap(e=>e.lessons.map(a=>({...a,moduleTitle:e.title})))}function B(t){const e=R(t),a=e.filter((s,i)=>m.completedLessons.includes(`${t.slug}:${i}`)).length;return{completed:a,total:e.length,percent:e.length?Math.round(a/e.length*100):0}}function se(t){const e=R(t),a=e.findIndex((s,i)=>!m.completedLessons.includes(`${t.slug}:${i}`));return a===-1?Math.max(0,e.length-1):a}function W(t){const e=B(t);return`<div class="progress-wrap" aria-label="Progres ${e.percent}%">
        <span class="progress-track"><span class="progress-fill" style="width:${e.percent}%"></span></span>
        <span>${e.completed}/${e.total} · ${e.percent}%</span>
    </div>`}function N(t){B(t);const e=R(t).length;return`<article class="course-card" data-course="${r(t.slug)}">
        <div class="card-top">
            <span class="status-pill free">Gratis</span>
            <span class="level">${r(t.level)}</span>
        </div>
        <p class="tag">${r(t.category)}</p>
        <h3>${r(t.title)}</h3>
        <p>${r(t.description)}</p>
        <div class="course-facts">${e} pelajaran · ${t.quizzes.length} kuis</div>
        ${W(t)}
        <div class="card-actions"><a class="button button-small button-quiet" href="#course/${encodeURIComponent(t.slug)}">Buka kursus</a></div>
    </article>`}function ie(t,e){return`<div class="shell">
        <aside class="sidebar">
            <div class="sidebar-top">
                <a class="brand" href="#dashboard"><span class="brand-mark">&lt;/&gt;</span><span>CodeAcademy<br>Indonesia</span></a>
                <span class="demo-label">DEMO SISWA</span>
            </div>
            <nav class="nav-list" aria-label="Navigasi demo siswa">
                ${[["dashboard","⌂","Dashboard"],["catalog","▦","Katalog"],["editor","</>","Code Editor"],["certificates","✦","Sertifikat"],["premium","＋","Premium"]].map(([s,i,o])=>`<a class="nav-item ${e===s?"is-active":""}" href="#${s}" ${e===s?'aria-current="page"':""}>
                    <span class="nav-icon" aria-hidden="true">${i}</span>${o}
                </a>`).join("")}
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
            <main class="content" id="main-content">${t}</main>
            <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
        </div>
    </div>`}function oe(){const t=f.filter(i=>B(i).completed>0),e=m.completedLessons.length,a=Object.keys(m.quizResults).length,s=f.filter(i=>B(i).completed===0).slice(0,3);return`<section class="welcome-row">
        <div><p class="tag">Ruang belajarmu</p><h1>Selamat datang, Siswa Demo</h1><p class="muted">Lanjutkan belajar dengan langkah kecil hari ini.</p></div>
        <a class="button button-primary" href="#catalog">Jelajahi kursus <span aria-hidden="true">→</span></a>
    </section>
    <section class="grid stats-grid" aria-label="Ringkasan progres">
        <article class="stat"><span class="stat-label">Kursus dipelajari</span><strong class="stat-value">${t.length}</strong></article>
        <article class="stat"><span class="stat-label">Pelajaran selesai</span><strong class="stat-value">${e}</strong></article>
        <article class="stat"><span class="stat-label">Kuis dicoba</span><strong class="stat-value">${a}</strong></article>
        <article class="stat"><span class="stat-label">Kursus gratis</span><strong class="stat-value">${f.length}</strong></article>
    </section>
    <section>
        <div class="section-heading"><div><p class="tag">Lanjutkan progres</p><h2>Kursus saya</h2></div><a href="#catalog">Lihat katalog →</a></div>
        <div class="grid course-grid">${t.map(N).join("")||'<div class="empty-state">Pilih kursus gratis dari katalog untuk mulai belajar.</div>'}</div>
    </section>
    <section>
        <div class="section-heading"><div><p class="tag">Rekomendasi</p><h2>Jelajahi materi gratis</h2></div></div>
        <div class="grid course-grid">${s.map(N).join("")}</div>
    </section>
    <p class="footer-note">Progres dan draft editor disimpan di browser ini saja; tidak ada sinkronisasi ke server.</p>`}function re(){const t=[...new Set(f.map(e=>e.category))].sort((e,a)=>e.localeCompare(a,"id"));return`<section class="page-intro">
        <p class="tag">Katalog belajar · ${f.length} kursus gratis</p><h1 class="page-title">Temukan kursus berikutnya.</h1>
        <p>Semua materi gratis yang tersedia pada kurikulum demo, termasuk pelajaran, latihan, kuis, dan tugas.</p>
    </section>
    <div class="search-row">
        <label class="search-control"><span class="visually-hidden">Cari kursus</span><input id="course-search" class="search-input" type="search" placeholder="Cari HTML, JavaScript, Python..." aria-label="Cari kursus"></label>
        <label class="search-control"><span class="visually-hidden">Kategori kursus</span><select id="course-category" class="search-input" aria-label="Kategori kursus"><option value="">Semua kategori</option>${t.map(e=>`<option value="${r(e)}">${r(e)}</option>`).join("")}</select></label>
    </div>
    <p id="course-count" class="muted small"></p>
    <div id="course-results" class="grid course-grid">${f.map(N).join("")}</div>`}function le(t,e){if(!e)return"";const a=e.score>=t.passingGrade,s=e.answers??[];return`<div class="notice ${a?"notice-success":""}" role="status">
        Nilai ${e.score}% · ${a?"Lulus":"Belum mencapai nilai kelulusan"} (minimal ${t.passingGrade}%)
    </div>
    <div class="quiz-review">${t.questions.map((i,o)=>{const d=Number(s[o]),n=i.options.find(l=>l.correct),c=i.options.findIndex(l=>l.correct),u=d===c;return`<article class="quiz-feedback ${u?"is-correct":"is-incorrect"}">
            <strong>${o+1}. ${r(i.text)}</strong>
            <p>${u?"Jawaban benar.":`Jawaban benar: ${r((n==null?void 0:n.text)??"Tidak tersedia")}`}</p>
            ${i.explanation?`<p class="muted">${r(i.explanation)}</p>`:""}
        </article>`}).join("")}</div>`}function ce(t){const e=f.find(n=>n.slug===t);if(!e)return _();let a=0;const s=e.modules.map((n,c)=>{const u=n.lessons.map(l=>{const p=a++,g=m.completedLessons.includes(`${e.slug}:${p}`);return`<div class="lesson-row">
                <div><strong>${g?"✓ ":`${p+1}. `}${r(l.title)}</strong><span class="muted small">${r(n.title)} · ${l.durationMinutes} menit</span></div>
                <a href="#lesson/${encodeURIComponent(e.slug)}/${p}">${g?"Ulangi":"Mulai"} →</a>
            </div>`}).join("");return`<details class="module-card" ${c===0?"open":""}>
            <summary><span><strong>${r(n.title)}</strong><small>${r(n.description)}</small></span><span>${n.lessons.length} pelajaran</span></summary>
            <div class="lesson-list">${u}</div>
        </details>`}).join(""),i=e.quizzes.map((n,c)=>{const u=m.quizResults[`${e.slug}:${c}`];return`<div class="lesson-row">
            <div><strong>${r(n.title)}</strong><span class="muted small">${n.questions.length} soal · ${n.type==="exam"?"Ujian akhir":"Kuis"}</span></div>
            <a href="#quiz/${encodeURIComponent(e.slug)}/${c}">${u?`Nilai ${u.score}%`:"Mulai"} →</a>
        </div>`}).join(""),o=e.assignments.map(n=>`<article class="assignment-card">
        <h3>${r(n.title)}</h3><div class="rich-content">${n.descriptionHtml}</div>
        <p class="muted small">Nilai maksimal: ${n.maxScore} · Pengumpulan berkas tidak tersedia di demo statis.</p>
    </article>`).join(""),d=(e.projects??[]).map(n=>`<article class="assignment-card">
        <h3>${r(n.title)}</h3><p>${r(n.objective)}</p>
        <div class="rich-content">${n.descriptionHtml}${n.requirementsHtml}${n.instructionsHtml}</div>
        ${n.tools?`<p><strong>Perangkat:</strong> ${r(n.tools)}</p>`:""}
        ${n.rubricHtml?`<div class="rich-content"><h4>Rubrik penilaian</h4>${n.rubricHtml}</div>`:""}
        <p class="muted small">Proyek hanya ditampilkan sebagai materi; pengumpulan tidak tersedia.</p>
    </article>`).join("");return`<section class="page-intro">
        <a class="small" href="#catalog">← Kembali ke katalog</a>
        <p class="tag" style="margin-top:1.3rem">${r(e.category)} · ${r(e.level)} · Gratis</p>
        <h1 class="page-title">${r(e.title)}</h1><p>${r(e.description)}</p>
        ${W(e)}
    </section>
    <section class="panel"><div class="section-heading" style="margin-top:0"><div><p class="tag">Rencana belajar</p><h2>Materi kursus</h2></div>
        <a class="button button-small button-primary" href="#lesson/${encodeURIComponent(e.slug)}/${se(e)}">Lanjutkan belajar</a>
    </div><div class="module-list">${s}</div></section>
    <section class="panel content-section"><div class="section-heading"><div><p class="tag">Evaluasi pemahaman</p><h2>Kuis dan ujian</h2></div><span class="muted small">${e.quizzes.length} tersedia</span></div>
        <div class="lesson-list">${i||'<div class="empty-state">Belum ada kuis.</div>'}</div>
    </section>
    ${o?`<section class="panel content-section"><div class="section-heading"><div><p class="tag">Latihan mandiri</p><h2>Tugas</h2></div></div>${o}</section>`:""}
    ${d?`<section class="panel content-section"><div class="section-heading"><div><p class="tag">Proyek</p><h2>Proyek akhir</h2></div></div>${d}</section>`:""}`}function de(t,e){const a=f.find(l=>l.slug===t);if(!a)return _();const s=R(a),i=Number.parseInt(e,10);if(!Number.isInteger(i)||i<0||i>=s.length)return _();const o=s[i],d=`${a.slug}:${i}`,n=m.completedLessons.includes(d),c=i+1,u=o.exercises.map(l=>`<article class="exercise-card">
        <div class="card-top"><h3>${r(l.title)}</h3><span class="status-pill">${r(l.language.toUpperCase())} · ${r(l.difficulty)}</span></div>
        <p>${r(l.description)}</p><div class="rich-content">${l.instructionsHtml}</div>
        <details class="code-details"><summary>Lihat kode awal</summary><pre><code>${r(l.starterCode)}</code></pre></details>
        ${l.hint?`<details class="code-details"><summary>Petunjuk</summary><p>${r(l.hint)}</p></details>`:""}
        <button class="button button-small button-quiet" type="button" data-action="edit-exercise" data-language="${r(l.language)}" data-code="${r(l.starterCode)}">Buka kode awal di editor</button>
    </article>`).join("");return`<section class="page-intro">
        <a class="small" href="#course/${encodeURIComponent(a.slug)}">← ${r(a.title)}</a>
        <p class="tag" style="margin-top:1.3rem">${r(o.moduleTitle)} · Pelajaran ${i+1} dari ${s.length}</p>
        <h1 class="page-title">${r(o.title)}</h1><p class="muted">${o.durationMinutes} menit</p>
        ${W(a)}
    </section>
    <article class="panel lesson-body">
        <div class="rich-content lesson-content">${o.contentHtml}</div>
        ${u?`<section class="content-section"><div class="section-heading"><div><p class="tag">Praktik</p><h2>Latihan praktik</h2></div></div>${u}</section>`:""}
        <div class="card-actions" style="margin-top:1.5rem">
            <button class="button ${n?"":"button-primary"}" type="button" data-action="complete-lesson" data-course="${r(a.slug)}" data-lesson="${i}">${n?"Pelajaran selesai ✓":"Tandai selesai"}</button>
            ${c<s.length?`<a class="button button-quiet" href="#lesson/${encodeURIComponent(a.slug)}/${c}">Pelajaran berikutnya →</a>`:`<a class="button button-quiet" href="#course/${encodeURIComponent(a.slug)}">Kembali ke kursus →</a>`}
        </div>
    </article>`}function ue(t,e){const a=f.find(n=>n.slug===t),s=Number.parseInt(e,10);if(!a||!Number.isInteger(s)||s<0||s>=a.quizzes.length)return _();const i=a.quizzes[s],o=m.quizResults[`${a.slug}:${s}`],d=i.questions.map((n,c)=>`<fieldset class="quiz-question" ${o?"disabled":""}>
        <legend>${c+1}. ${r(n.text)} <span class="muted">(${n.points} poin)</span></legend>
        <div class="quiz-options">${n.options.map((u,l)=>{var p;return`<label>
            <input type="radio" name="question-${c}" value="${l}" ${((p=o==null?void 0:o.answers)==null?void 0:p[c])===l?"checked":""}>
            <span>${r(u.text)}</span>
        </label>`}).join("")}</div>
    </fieldset>`).join("");return`<section class="page-intro">
        <a class="small" href="#course/${encodeURIComponent(a.slug)}">← ${r(a.title)}</a>
        <p class="tag" style="margin-top:1.3rem">${i.type==="exam"?"Ujian akhir":"Kuis"} · ${i.questions.length} soal</p>
        <h1 class="page-title">${r(i.title)}</h1>
        <p>${r(i.description||"Jawab pertanyaan untuk memeriksa pemahamanmu.")}</p>
    </section>
    <section class="panel">
        <p class="muted small">Nilai kelulusan ${i.passingGrade}%${i.durationMinutes?` · ${i.durationMinutes} menit`:""}. Jawaban dan nilai hanya disimpan di browser ini.</p>
        ${o?le(i,o):""}
        <form id="quiz-form" data-course="${r(a.slug)}" data-quiz-index="${s}" ${o?"hidden":""}>
            ${d}
            <button class="button button-primary" type="submit">Kirim jawaban</button>
        </form>
        ${o?'<button class="button button-small" type="button" data-action="retry-quiz">Coba lagi</button>':""}
    </section>`}function pe(){return`<section class="page-intro">
        <p class="tag">Ruang praktik</p><h1 class="page-title">Code Editor</h1>
        <p>Editor memakai Monaco. HTML dan CSS tampil di pratinjau terisolasi; JavaScript berjalan di Web Worker terpisah dengan batas waktu. PHP, Python, TypeScript, SQL, Bash, dan Dart hanya dapat diedit.</p>
        <div class="notice">Kode tidak dikirim ke server. Editor tidak menyediakan akses jaringan, sistem berkas, database, atau backend. Jangan masukkan data pribadi.</div>
    </section>
    <section class="editor-panel" aria-label="Code editor">
        <div class="editor-toolbar editor-main-toolbar">
            <label class="language-control" for="editor-language">Bahasa
                <select id="editor-language" class="search-input">${Object.entries(b).map(([e,a])=>`<option value="${e}">${a.label}${P.has(e)?"":" · editor saja"}</option>`).join("")}</select>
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
    </div>`}function me(){return`<section class="page-intro"><p class="tag">Pencapaian</p><h1 class="page-title">Sertifikat</h1><p>Bagian ini hanya pratinjau; demo statis tidak menerbitkan sertifikat resmi.</p></section>
        <div class="certificate-sample"><p class="tag">CodeAcademy Indonesia · Contoh</p><h2>Sertifikat belajar</h2><p class="muted">Siswa Demo</p><p>Sertifikat resmi memerlukan akun pada aplikasi dengan backend.</p><span class="status-pill">Pratinjau saja</span></div>`}function ge(){return`<section class="page-intro"><p class="tag">Paket belajar</p><h1 class="page-title">Materi Gratis</h1><p>Katalog demo ini hanya memuat materi gratis. Kursus Premium dan pembayaran tidak tersedia di versi statis.</p></section>
        <div class="grid stats-grid"><article class="stat"><span class="stat-label">Kursus gratis</span><strong class="stat-value">${f.length}</strong></article>
        <article class="stat"><span class="stat-label">Pelajaran</span><strong class="stat-value">${f.reduce((t,e)=>t+R(e).length,0)}</strong></article></div>
        <a class="button button-primary" href="#catalog">Jelajahi katalog gratis</a>`}function _(){return'<section class="empty-state"><h1>Halaman demo tidak ditemukan</h1><a href="#dashboard">Kembali ke dashboard</a></section>'}function V(){return location.hash.replace(/^#\/?/,"").split("/").filter(Boolean).map(t=>decodeURIComponent(t))}function he(){U&&window.clearTimeout(U),E(),T==null||T.dispose(),T=null,h==null||h.dispose(),h=null;for(const t of x.values())t.dispose();x=new Map}function fe(){return z||(z=Promise.all([$(()=>import("./chunks/editor.api-CkPZpDt_.js"),__vite__mapDeps([0,1]),import.meta.url),$(()=>import("./chunks/register-DZ1yAAgY.js"),__vite__mapDeps([2,3,0,1]),import.meta.url),$(()=>import("./chunks/register-BIE3DGAs.js"),__vite__mapDeps([4,3,0,1]),import.meta.url),$(()=>import("./chunks/register-bTnBWODg.js"),__vite__mapDeps([5,3,0,1]),import.meta.url),$(()=>import("./chunks/register-CbuyG0CG.js"),__vite__mapDeps([6,3,0,1]),import.meta.url),$(()=>import("./chunks/register-DbXYczrH.js"),__vite__mapDeps([7,3,0,1]),import.meta.url),$(()=>import("./chunks/register-C2LRTaHk.js"),__vite__mapDeps([8,3,0,1]),import.meta.url),$(()=>import("./chunks/register-CsqP5kvf.js"),__vite__mapDeps([9,3,0,1]),import.meta.url),$(()=>import("./chunks/register-Bowbfgw4.js"),__vite__mapDeps([10,3,0,1]),import.meta.url),$(()=>import("./chunks/register-CJK2I1Rb.js"),__vite__mapDeps([11,3,0,1]),import.meta.url)]).then(([t])=>(j=t,t)).catch(t=>{throw z=null,t})),z}function q(){const[t="home",e,a]=V();if(he(),t==="home"){document.querySelector("#app").innerHTML=`<main class="landing">
            <p class="eyebrow">Demo publik · tanpa akun sungguhan</p>
            <h1>Belajar coding.<br><span>Bangun masa depan.</span></h1>
            <p class="lead">Jelajahi semua ${f.length} kursus gratis, materi lengkap, kuis, latihan, dan editor kode mandiri.</p>
            <a class="button button-primary" href="#dashboard">Buka demo siswa</a>
            <p class="fine-print">Simulasi statis untuk satu profil siswa. Tanpa password; progres hanya tersimpan di browser ini.</p>
        </main>`;return}const s={dashboard:()=>oe(),catalog:()=>re(),course:()=>ce(e),lesson:()=>de(e,a),quiz:()=>ue(e,a),editor:()=>pe(),certificates:()=>me(),premium:()=>ge()},i=["course","lesson","quiz"].includes(t)?"catalog":t,o=(s[t]??_)();document.querySelector("#app").innerHTML=ie(o,i),$e(t)}function L(t){const e=document.querySelector("#toast");e&&(e.textContent=t,e.hidden=!1,window.clearTimeout(L.timeout),L.timeout=window.setTimeout(()=>{e.hidden=!0},2800))}function K(t){!h||!b[t]||(m.editorDrafts[t]=h.getValue(),m.activeLanguage=t,w())}function A(){const t=document.querySelector("#editor-diagnostic"),e=h==null?void 0:h.getModel();if(!t||!e||!j)return;const a=j.editor.getModelMarkers({resource:e.uri}).filter(s=>s.severity===j.MarkerSeverity.Error).sort((s,i)=>s.startLineNumber-i.startLineNumber)[0];t.textContent=a?`Baris ${a.startLineNumber}, kolom ${a.startColumn}: ${a.message}`:"Pemeriksaan sintaks editor tidak tersedia pada demo statis."}function Y(t,e=""){const a=new DOMParser().parseFromString(t,"text/html"),s=[...a.querySelectorAll("style")].map(n=>n.textContent);a.querySelectorAll("script, iframe, object, embed, form, base, meta, link, svg, math").forEach(n=>n.remove()),a.querySelectorAll("*").forEach(n=>{for(const c of[...n.attributes]){const u=c.name.toLowerCase(),l=c.value.trim().toLowerCase();(u.startsWith("on")||["srcdoc","formaction","action","srcset"].includes(u)||["src","href","xlink:href"].includes(u)&&!(u==="href"&&l.startsWith("#"))&&!l.startsWith("data:image/"))&&n.removeAttribute(c.name)}});const i=[...s,e].map(n=>n.replace(/<\/style/gi,"<\\/style")).join(`
`),o="default-src 'none'; script-src 'none'; style-src 'unsafe-inline'; img-src data:; font-src data:; connect-src 'none'; object-src 'none'; frame-src 'none'; form-action 'none'; base-uri 'none'",d=a.body.innerHTML||"<main><h1>Pratinjau HTML/CSS</h1><p>Tulis HTML untuk melihat hasilnya.</p></main>";return`<!doctype html><html lang="id"><head><meta charset="utf-8"><meta http-equiv="Content-Security-Policy" content="${o}"><style>body{font-family:system-ui,sans-serif;padding:1rem}${i}</style></head><body>${d}</body></html>`}function H(t){const e=document.querySelector("#runner-output");if(!e)return;const a=e.dataset.hasOutput==="true"?e.textContent:"";e.textContent=`${a}${a?`
`:""}${String(t).slice(0,3e3)}`.slice(0,8e3),e.dataset.hasOutput="true"}function E(){I&&window.clearTimeout(I),I=null,C==null||C.terminate(),C=null,M&&URL.revokeObjectURL(M),M=null}function be(t){E();const a=`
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
                ${t.slice(0,2e4)}
            })(demoConsole);
        } catch (error) {
            send('error', error && error.message ? error.message : error);
        }
        self.postMessage({ type: 'done' });
    `,s=new Blob([a],{type:"text/javascript"});M=URL.createObjectURL(s),C=new Worker(M);const i=document.querySelector("#runner-output");i.textContent="Menjalankan JavaScript di Worker terisolasi…",i.dataset.hasOutput="true",document.querySelector("#editor-notice").textContent=`JavaScript berjalan tanpa akses DOM atau jaringan · batas ${J/1e3} detik.`,C.onmessage=o=>{var d,n,c;((d=o.data)==null?void 0:d.type)==="log"&&H(o.data.message),((n=o.data)==null?void 0:n.type)==="error"&&(H(`Error: ${o.data.message}`),document.querySelector("#editor-diagnostic").textContent=`Error JavaScript: ${o.data.message}`),((c=o.data)==null?void 0:c.type)==="done"&&(E(),i.textContent==="Menjalankan JavaScript di Worker terisolasi…"&&(i.textContent="Program selesai tanpa output."))},C.onerror=o=>{H(`Error JavaScript: ${o.message||"Sintaks kode tidak valid."}`),document.querySelector("#editor-diagnostic").textContent=`JavaScript gagal · baris ${o.lineno||"?"}`,E()},I=window.setTimeout(()=>{E(),H(`Eksekusi dihentikan setelah batas ${J/1e3} detik.`),document.querySelector("#editor-diagnostic").textContent="Eksekusi melewati batas waktu dan dihentikan."},J)}function ve(){const t=document.querySelector("#editor-language").value,e=(h==null?void 0:h.getValue())??"",a=document.querySelector("#preview-frame"),s=document.querySelector("#editor-notice"),i=document.querySelector("#editor-diagnostic");if(!e.trim()){s.textContent="Editor kosong. Tulis kode sebelum menjalankan.";return}if(!P.has(t)){s.textContent=`${b[t].label} hanya tersedia sebagai editor; runner tidak disertakan pada GitHub Pages.`;return}if(E(),i.textContent="Pemeriksaan sintaks editor tidak tersedia pada demo statis.",t==="javascript"){be(e);return}if(t==="html"){const d=ae(e);if(d){i.textContent=`Baris ${d.line??"?"}: ${d.message}`,s.textContent="Perbaiki struktur HTML sebelum membuka pratinjau.";return}a.srcdoc=Y(e),s.textContent="Pratinjau HTML/CSS diperbarui. Script dalam dokumen HTML dinonaktifkan.";return}const o='<!doctype html><html lang="id"><head><title>Pratinjau CSS</title></head><body><main><h1>Pratinjau CSS</h1><p>Ubah aturan CSS untuk mengubah tampilan halaman ini.</p><button type="button">Contoh tombol</button></main></body></html>';a.srcdoc=Y(o,e),s.textContent="Pratinjau CSS diperbarui."}async function ke(){const t=document.querySelector("#code-editor");if(!t||(await fe(),!t.isConnected))return;const e=document.querySelector("#editor-language"),a=Object.hasOwn(b,m.activeLanguage)?m.activeLanguage:"html";e.value=a,x=new Map(Object.entries(b).map(([s,i])=>[s,j.editor.createModel(m.editorDrafts[s]??i.example,i.monacoLanguage??s)])),h=j.editor.create(t,{model:x.get(a),theme:"vs-dark",automaticLayout:!0,minimap:{enabled:!1},scrollBeyondLastLine:!1,lineNumbers:"on",tabSize:4,wordWrap:"on",fontSize:14,padding:{top:14,bottom:14}}),T=j.editor.onDidChangeMarkers(A),h.onDidChangeModelContent(()=>{window.clearTimeout(U),U=window.setTimeout(()=>K(e.value),250),A()}),e.addEventListener("change",()=>{K(m.activeLanguage),m.activeLanguage=e.value,w(),h.setModel(x.get(e.value));const s=P.has(e.value);document.querySelector('[data-action="run-code"]').disabled=!s,document.querySelector("#editor-notice").textContent=s?`${b[e.value].label} siap. Kode berjalan hanya pada fitur sandbox yang tersedia.`:`${b[e.value].label} hanya dapat diedit; runner memerlukan backend.`,A()}),document.querySelector('[data-action="run-code"]').addEventListener("click",ve),document.querySelector('[data-action="reset-code"]').addEventListener("click",()=>{const s=e.value;h.setValue(b[s].example),K(s),document.querySelector("#editor-notice").textContent="Contoh kode dipulihkan.",L("Contoh kode dipulihkan.")}),document.querySelector('[data-action="copy-code"]').addEventListener("click",async()=>{try{await navigator.clipboard.writeText(h.getValue()),L("Kode disalin ke clipboard.")}catch(s){console.error("Kode tidak dapat disalin ke clipboard.",s),L("Clipboard tidak tersedia. Pilih dan salin kode secara manual.")}}),document.querySelector('[data-action="download-code"]').addEventListener("click",()=>{const s=e.value,i=URL.createObjectURL(new Blob([h.getValue()],{type:"text/plain;charset=utf-8"})),o=document.createElement("a");o.href=i,o.download=`latihan.${b[s].extension}`,o.click(),window.setTimeout(()=>URL.revokeObjectURL(i),0)}),document.querySelector('[data-action="clear-output"]').addEventListener("click",()=>{E();const s=document.querySelector("#runner-output");s.textContent="Output dibersihkan.",s.dataset.hasOutput="false",document.querySelector("#editor-diagnostic").textContent="Belum ada diagnostik."}),document.querySelector('[data-action="run-code"]').disabled=!P.has(a),document.querySelector("#editor-notice").textContent=P.has(a)?`${b[a].label} siap.`:`${b[a].label} hanya dapat diedit; runner memerlukan backend.`,A()}function $e(t){if(document.querySelectorAll('[data-action="reset"]').forEach(e=>{e.addEventListener("click",()=>{m=structuredClone(D),w(),location.hash="#dashboard",q(),L("Progres dan draft demo sudah direset.")})}),document.querySelectorAll('[data-action="complete-lesson"]').forEach(e=>{e.addEventListener("click",()=>{const a=`${e.dataset.course}:${e.dataset.lesson}`;m.completedLessons.includes(a)||m.completedLessons.push(a),w(),q(),L("Progres tersimpan di browser ini.")})}),document.querySelectorAll('[data-action="edit-exercise"]').forEach(e=>{e.addEventListener("click",()=>{const a=Object.hasOwn(b,e.dataset.language)?e.dataset.language:"html";m.activeLanguage=a,m.editorDrafts[a]=e.dataset.code??b[a].example,w(),location.hash="#editor"})}),document.querySelectorAll('[data-action="retry-quiz"]').forEach(e=>{e.addEventListener("click",()=>{const[,a,s]=V();delete m.quizResults[`${a}:${s}`],w(),q()})}),t==="catalog"){const e=document.querySelector("#course-search"),a=document.querySelector("#course-category"),s=document.querySelector("#course-results"),i=document.querySelector("#course-count"),o=()=>{const d=e.value.trim().toLocaleLowerCase("id"),n=a.value,c=f.filter(u=>`${u.title} ${u.category} ${u.level}`.toLocaleLowerCase("id").includes(d)&&(!n||u.category===n));s.innerHTML=c.map(N).join("")||'<div class="empty-state">Kursus tidak ditemukan. Coba kata kunci atau kategori lain.</div>',i.textContent=`Menampilkan ${c.length} dari ${f.length} kursus gratis`};e.addEventListener("input",o),a.addEventListener("change",o),o()}if(t==="quiz"){const e=document.querySelector("#quiz-form");e&&e.addEventListener("submit",a=>{a.preventDefault();const[,s,i]=V(),o=f.find(g=>g.slug===s),d=o==null?void 0:o.quizzes[Number(i)];if(!o||!d)return;const n=new FormData(e),c=d.questions.map((g,y)=>{const v=n.get(`question-${y}`);return v===null?-1:Number(v)}),u=d.questions.reduce((g,y)=>g+y.points,0),l=d.questions.reduce((g,y,v)=>{var S;return g+((S=y.options[c[v]])!=null&&S.correct?y.points:0)},0),p=u?Math.round(l/u*100):0;m.quizResults[`${o.slug}:${i}`]={score:p,answers:c},w(),q(),L("Jawaban kuis dinilai di browser ini.")})}t==="editor"&&ke().catch(e=>{console.error("Editor statis gagal disiapkan.",e);const a=document.querySelector("#editor-notice");a&&(a.textContent=`Editor gagal dimuat: ${e.message}`)})}async function ye(){const t=await fetch("./static-demo-content.json");if(!t.ok)throw new Error(`Materi kursus gagal dimuat (HTTP ${t.status}).`);const e=await t.json();if(e.version!==1||!Array.isArray(e.courses)||e.courses.length===0)throw new Error("Berkas materi kursus tidak berisi kurikulum statis yang valid.");f=e.courses,q()}window.addEventListener("hashchange",q);ye().catch(t=>{console.error("Demo statis tidak dapat dimulai.",t),document.querySelector("#app").innerHTML=`<main class="landing">
        <p class="eyebrow">Materi demo tidak tersedia</p>
        <h1>Gagal memuat kurikulum.</h1>
        <p class="lead">${r(t.message)} Muat ulang halaman atau laporkan masalah pada repositori.</p>
    </main>`});export{$ as _};
