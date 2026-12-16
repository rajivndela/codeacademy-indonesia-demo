const __vite__mapDeps=(i,m=__vite__mapDeps,d=(m.f||(m.f=["./chunks/editor.api-CkPZpDt_.js","./assets/editor.css","./chunks/register-DZ1yAAgY.js","./chunks/_.contribution-D6yrhZEx.js","./chunks/register-BIE3DGAs.js","./chunks/register-bTnBWODg.js","./chunks/register-CbuyG0CG.js","./chunks/register-DbXYczrH.js","./chunks/register-C2LRTaHk.js","./chunks/register-CsqP5kvf.js","./chunks/register-Bowbfgw4.js","./chunks/register-CJK2I1Rb.js"])))=>i.map(i=>d[i]);
const ee="modulepreload",te=function(t,e){return new URL(t,e).href},F={},S=function(e,a,s){let i=Promise.resolve();if(a&&a.length>0){let u=function(r){return Promise.all(r.map(m=>Promise.resolve(m).then(d=>({status:"fulfilled",value:d}),d=>({status:"rejected",reason:d}))))};const n=document.getElementsByTagName("link"),l=document.querySelector("meta[property=csp-nonce]"),p=(l==null?void 0:l.nonce)||(l==null?void 0:l.getAttribute("nonce"));i=u(a.map(r=>{if(r=te(r,s),r in F)return;F[r]=!0;const m=r.endsWith(".css"),d=m?'[rel="stylesheet"]':"";if(!!s)for(let $=n.length-1;$>=0;$--){const O=n[$];if(O.href===r&&(!m||O.rel==="stylesheet"))return}else if(document.querySelector(`link[href="${r}"]${d}`))return;const b=document.createElement("link");if(b.rel=m?"stylesheet":ee,m||(b.as="script"),b.crossOrigin="",b.href=r,p&&b.setAttribute("nonce",p),document.head.appendChild(b),m)return new Promise(($,O)=>{b.addEventListener("load",$),b.addEventListener("error",()=>O(new Error(`Unable to preload CSS for ${r}`)))})}))}function o(u){const n=new Event("vite:preloadError",{cancelable:!0});if(n.payload=u,window.dispatchEvent(n),!n.defaultPrevented)throw u}return i.then(u=>{for(const n of u||[])n.status==="rejected"&&o(n.reason);return e().catch(o)})},Q=new Set(["area","base","br","col","embed","hr","img","input","link","meta","param","source","track","wbr"]);function ae(t,e){return t.slice(0,e).split(/\r\n|\r|\n/).length}function Y(t,e){let a="";for(let s=e;s<t.length;s+=1){const i=t[s];if(a)i===a&&(a="");else if(i==='"'||i==="'")a=i;else if(i===">")return s}return-1}function y(t,e,a){return{message:t,line:ae(e,a)}}function ne(t){const e=[];let a=0;for(;a<t.length;){if(t.startsWith("<!--",a)){const m=t.indexOf("-->",a+4);if(m===-1)return y("Komentar HTML belum ditutup dengan -->.",t,a);a=m+3;continue}if(t[a]!=="<"){a+=1;continue}if(t[a+1]==="!"||t[a+1]==="?"){const m=Y(t,a+2);if(m===-1)return y("Deklarasi HTML belum ditutup dengan >.",t,a);a=m+1;continue}const i=t[a+1]==="/",o=a+(i?2:1),u=/^[A-Za-z][A-Za-z0-9:-]*/.exec(t.slice(o));if(!u){if(i)return y("Tag penutup HTML tidak lengkap.",t,a);a+=1;continue}const n=u[0].toLowerCase(),l=Y(t,o+u[0].length);if(l===-1)return y(`Tag ${i?"penutup":"pembuka"} <${n}> belum lengkap; tambahkan >.`,t,a);const p=t.slice(o+u[0].length,l).trim();if(i){if(p)return y(`Tag penutup </${n}> memiliki isi yang tidak valid.`,t,a);if(Q.has(n))return y(`Elemen <${n}> tidak memiliki tag penutup.`,t,a);const m=e.at(-1);if((m==null?void 0:m.name)!==n)return e.findLast(g=>g.name===n)?y(`Tag <${m.name}> harus ditutup sebelum </${n}>.`,t,a):y(`Tag penutup </${n}> tidak memiliki tag pembuka yang cocok.`,t,a);e.pop(),a=l+1;continue}const r=/\/\s*$/.test(p);if(Q.has(n)){a=l+1;continue}if(r)return y(`Tag <${n}/> tidak dapat menutup dirinya sendiri di HTML; gunakan </${n}>.`,t,a);if(e.push({name:n,index:a}),a=l+1,n==="script"||n==="style"){const m=new RegExp(`<\\/\\s*${n}\\s*>`,"ig");m.lastIndex=a;const d=m.exec(t);if(!d)return y(`Tag <${n}> belum ditutup.`,t,e.at(-1).index);a=d.index}}const s=e.at(-1);return s?y(`Tag <${s.name}> belum ditutup.`,t,s.index):null}const X="codeacademy-static-demo-v1",D={completedLessons:["html-fundamental-dari-nol:0"],quizResults:{},editorDrafts:{},activeLanguage:"html"},k={html:{label:"HTML",extension:"html",example:`<!doctype html>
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
}`}},T=new Set(["html","css","javascript"]),J=2500;function se(){const t=localStorage.getItem(X);if(!t)return structuredClone(D);try{const e=JSON.parse(t),a=e.editorDrafts&&typeof e.editorDrafts=="object"?Object.fromEntries(Object.entries(e.editorDrafts).filter(([s,i])=>Object.hasOwn(k,s)&&typeof i=="string")):{};return{completedLessons:Array.isArray(e.completedLessons)?e.completedLessons.filter(s=>typeof s=="string"):[...D.completedLessons],quizResults:e.quizResults&&typeof e.quizResults=="object"?e.quizResults:{},editorDrafts:a,activeLanguage:Object.hasOwn(k,e.activeLanguage)?e.activeLanguage:"html"}}catch(e){return console.error("Data progres demo tidak dapat dibaca; progres awal digunakan.",e),structuredClone(D)}}let h=se(),v=[],E=null,z=null,f=null,P=new Map,x=null,B=null,w=null,R=null,I=null;function C(){localStorage.setItem(X,JSON.stringify(h))}function c(t){return String(t??"").replace(/[&<>"']/g,e=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"})[e])}function _(t){return t.modules.flatMap(e=>e.lessons.map(a=>({...a,moduleTitle:e.title})))}function U(t){const e=_(t),a=e.filter((s,i)=>h.completedLessons.includes(`${t.slug}:${i}`)).length;return{completed:a,total:e.length,percent:e.length?Math.round(a/e.length*100):0}}function ie(t){const e=_(t),a=e.findIndex((s,i)=>!h.completedLessons.includes(`${t.slug}:${i}`));return a===-1?Math.max(0,e.length-1):a}function G(t){const e=U(t);return`<div class="progress-wrap" aria-label="Progres ${e.percent}%">
        <span class="progress-track"><span class="progress-fill" style="width:${e.percent}%"></span></span>
        <span>${e.completed}/${e.total} · ${e.percent}%</span>
    </div>`}function N(t){U(t);const e=_(t).length;return`<article class="course-card" data-course="${c(t.slug)}">
        <div class="card-top">
            <span class="status-pill free">Gratis</span>
            <span class="level">${c(t.level)}</span>
        </div>
        <p class="tag">${c(t.category)}</p>
        <h3>${c(t.title)}</h3>
        <p>${c(t.description)}</p>
        <div class="course-facts">${e} pelajaran · ${t.quizzes.length} kuis</div>
        ${G(t)}
        <div class="card-actions"><a class="button button-small button-quiet" href="#course/${encodeURIComponent(t.slug)}">Buka kursus</a></div>
    </article>`}function oe(t,e){return`<div class="shell">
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
    </div>`}function re(){const t=v.filter(i=>U(i).completed>0),e=h.completedLessons.length,a=Object.keys(h.quizResults).length,s=v.filter(i=>U(i).completed===0).slice(0,3);return`<section class="welcome-row">
        <div><p class="tag">Ruang belajarmu</p><h1>Selamat datang, Siswa Demo</h1><p class="muted">Lanjutkan belajar dengan langkah kecil hari ini.</p></div>
        <a class="button button-primary" href="#catalog">Jelajahi kursus <span aria-hidden="true">→</span></a>
    </section>
    <section class="grid stats-grid" aria-label="Ringkasan progres">
        <article class="stat"><span class="stat-label">Kursus dipelajari</span><strong class="stat-value">${t.length}</strong></article>
        <article class="stat"><span class="stat-label">Pelajaran selesai</span><strong class="stat-value">${e}</strong></article>
        <article class="stat"><span class="stat-label">Kuis dicoba</span><strong class="stat-value">${a}</strong></article>
        <article class="stat"><span class="stat-label">Kursus gratis</span><strong class="stat-value">${v.length}</strong></article>
    </section>
    <section>
        <div class="section-heading"><div><p class="tag">Lanjutkan progres</p><h2>Kursus saya</h2></div><a href="#catalog">Lihat katalog →</a></div>
        <div class="grid course-grid">${t.map(N).join("")||'<div class="empty-state">Pilih kursus gratis dari katalog untuk mulai belajar.</div>'}</div>
    </section>
    <section>
        <div class="section-heading"><div><p class="tag">Rekomendasi</p><h2>Jelajahi materi gratis</h2></div></div>
        <div class="grid course-grid">${s.map(N).join("")}</div>
    </section>
    <p class="footer-note">Progres dan draft editor disimpan di browser ini saja; tidak ada sinkronisasi ke server.</p>`}function le(){const t=[...new Set(v.map(e=>e.category))].sort((e,a)=>e.localeCompare(a,"id"));return`<section class="page-intro">
        <p class="tag">Katalog belajar · ${v.length} kursus gratis</p><h1 class="page-title">Temukan kursus berikutnya.</h1>
        <p>Semua materi gratis yang tersedia pada kurikulum demo, termasuk pelajaran, latihan, kuis, dan tugas.</p>
    </section>
    <div class="search-row">
        <label class="search-control"><span class="visually-hidden">Cari kursus</span><input id="course-search" class="search-input" type="search" placeholder="Cari HTML, JavaScript, Python..." aria-label="Cari kursus"></label>
        <label class="search-control"><span class="visually-hidden">Kategori kursus</span><select id="course-category" class="search-input" aria-label="Kategori kursus"><option value="">Semua kategori</option>${t.map(e=>`<option value="${c(e)}">${c(e)}</option>`).join("")}</select></label>
    </div>
    <p id="course-count" class="muted small"></p>
    <div id="course-results" class="grid course-grid">${v.map(N).join("")}</div>`}function ce(t,e){if(!e)return"";const a=e.score>=t.passingGrade,s=e.answers??[];return`<div class="notice ${a?"notice-success":""}" role="status">
        Nilai ${e.score}% · ${a?"Lulus":"Belum mencapai nilai kelulusan"} (minimal ${t.passingGrade}%)
    </div>
    <div class="quiz-review">${t.questions.map((i,o)=>{const u=Number(s[o]),n=i.options.find(r=>r.correct),l=i.options.findIndex(r=>r.correct),p=u===l;return`<article class="quiz-feedback ${p?"is-correct":"is-incorrect"}">
            <strong>${o+1}. ${c(i.text)}</strong>
            <p>${p?"Jawaban benar.":`Jawaban benar: ${c((n==null?void 0:n.text)??"Tidak tersedia")}`}</p>
            ${i.explanation?`<p class="muted">${c(i.explanation)}</p>`:""}
        </article>`}).join("")}</div>`}function ue(t){const e=v.find(n=>n.slug===t);if(!e)return M();let a=0;const s=e.modules.map((n,l)=>{const p=n.lessons.map(r=>{const m=a++,d=h.completedLessons.includes(`${e.slug}:${m}`);return`<div class="lesson-row">
                <div><strong>${d?"✓ ":`${m+1}. `}${c(r.title)}</strong><span class="muted small">${c(n.title)} · ${r.durationMinutes} menit</span></div>
                <a href="#lesson/${encodeURIComponent(e.slug)}/${m}">${d?"Ulangi":"Mulai"} →</a>
            </div>`}).join("");return`<details class="module-card" ${l===0?"open":""}>
            <summary><span><strong>${c(n.title)}</strong><small>${c(n.description)}</small></span><span>${n.lessons.length} pelajaran</span></summary>
            <div class="lesson-list">${p}</div>
        </details>`}).join(""),i=e.quizzes.map((n,l)=>{const p=h.quizResults[`${e.slug}:${l}`];return`<div class="lesson-row">
            <div><strong>${c(n.title)}</strong><span class="muted small">${n.questions.length} soal · ${n.type==="exam"?"Ujian akhir":"Kuis"}</span></div>
            <a href="#quiz/${encodeURIComponent(e.slug)}/${l}">${p?`Nilai ${p.score}%`:"Mulai"} →</a>
        </div>`}).join(""),o=e.assignments.map(n=>`<article class="assignment-card">
        <h3>${c(n.title)}</h3><div class="rich-content">${n.descriptionHtml}</div>
        <p class="muted small">Nilai maksimal: ${n.maxScore} · Pengumpulan berkas tidak tersedia di demo statis.</p>
    </article>`).join(""),u=(e.projects??[]).map(n=>`<article class="assignment-card">
        <h3>${c(n.title)}</h3><p>${c(n.objective)}</p>
        <div class="rich-content">${n.descriptionHtml}${n.requirementsHtml}${n.instructionsHtml}</div>
        ${n.tools?`<p><strong>Perangkat:</strong> ${c(n.tools)}</p>`:""}
        ${n.rubricHtml?`<div class="rich-content"><h4>Rubrik penilaian</h4>${n.rubricHtml}</div>`:""}
        <p class="muted small">Proyek hanya ditampilkan sebagai materi; pengumpulan tidak tersedia.</p>
    </article>`).join("");return`<section class="page-intro">
        <a class="small" href="#catalog">← Kembali ke katalog</a>
        <p class="tag" style="margin-top:1.3rem">${c(e.category)} · ${c(e.level)} · Gratis</p>
        <h1 class="page-title">${c(e.title)}</h1><p>${c(e.description)}</p>
        ${G(e)}
    </section>
    <section class="panel"><div class="section-heading" style="margin-top:0"><div><p class="tag">Rencana belajar</p><h2>Materi kursus</h2></div>
        <a class="button button-small button-primary" href="#lesson/${encodeURIComponent(e.slug)}/${ie(e)}">Lanjutkan belajar</a>
    </div><div class="module-list">${s}</div></section>
    <section class="panel content-section"><div class="section-heading"><div><p class="tag">Evaluasi pemahaman</p><h2>Kuis dan ujian</h2></div><span class="muted small">${e.quizzes.length} tersedia</span></div>
        <div class="lesson-list">${i||'<div class="empty-state">Belum ada kuis.</div>'}</div>
    </section>
    ${o?`<section class="panel content-section"><div class="section-heading"><div><p class="tag">Latihan mandiri</p><h2>Tugas</h2></div></div>${o}</section>`:""}
    ${u?`<section class="panel content-section"><div class="section-heading"><div><p class="tag">Proyek</p><h2>Proyek akhir</h2></div></div>${u}</section>`:""}`}function de(t,e){const a=v.find(r=>r.slug===t);if(!a)return M();const s=_(a),i=Number.parseInt(e,10);if(!Number.isInteger(i)||i<0||i>=s.length)return M();const o=s[i],u=`${a.slug}:${i}`,n=h.completedLessons.includes(u),l=i+1,p=o.exercises.map(r=>`<article class="exercise-card">
        <div class="card-top"><h3>${c(r.title)}</h3><span class="status-pill">${c(r.language.toUpperCase())} · ${c(r.difficulty)}</span></div>
        <p>${c(r.description)}</p><div class="rich-content">${r.instructionsHtml}</div>
        <details class="code-details"><summary>Lihat kode awal</summary><pre><code>${c(r.starterCode)}</code></pre></details>
        ${r.hint?`<details class="code-details"><summary>Petunjuk</summary><p>${c(r.hint)}</p></details>`:""}
        <button class="button button-small button-quiet" type="button" data-action="edit-exercise" data-language="${c(r.language)}" data-code="${c(r.starterCode)}">Buka kode awal di editor</button>
    </article>`).join("");return`<section class="page-intro">
        <a class="small" href="#course/${encodeURIComponent(a.slug)}">← ${c(a.title)}</a>
        <p class="tag" style="margin-top:1.3rem">${c(o.moduleTitle)} · Pelajaran ${i+1} dari ${s.length}</p>
        <h1 class="page-title">${c(o.title)}</h1><p class="muted">${o.durationMinutes} menit</p>
        ${G(a)}
    </section>
    <article class="panel lesson-body">
        <div class="rich-content lesson-content">${o.contentHtml}</div>
        ${p?`<section class="content-section"><div class="section-heading"><div><p class="tag">Praktik</p><h2>Latihan praktik</h2></div></div>${p}</section>`:""}
        <div class="card-actions" style="margin-top:1.5rem">
            <button class="button ${n?"":"button-primary"}" type="button" data-action="complete-lesson" data-course="${c(a.slug)}" data-lesson="${i}">${n?"Pelajaran selesai ✓":"Tandai selesai"}</button>
            ${l<s.length?`<a class="button button-quiet" href="#lesson/${encodeURIComponent(a.slug)}/${l}">Pelajaran berikutnya →</a>`:`<a class="button button-quiet" href="#course/${encodeURIComponent(a.slug)}">Kembali ke kursus →</a>`}
        </div>
    </article>`}function pe(t,e){const a=v.find(n=>n.slug===t),s=Number.parseInt(e,10);if(!a||!Number.isInteger(s)||s<0||s>=a.quizzes.length)return M();const i=a.quizzes[s],o=h.quizResults[`${a.slug}:${s}`],u=i.questions.map((n,l)=>`<fieldset class="quiz-question" ${o?"disabled":""}>
        <legend>${l+1}. ${c(n.text)} <span class="muted">(${n.points} poin)</span></legend>
        <div class="quiz-options">${n.options.map((p,r)=>{var m;return`<label>
            <input type="radio" name="question-${l}" value="${r}" ${((m=o==null?void 0:o.answers)==null?void 0:m[l])===r?"checked":""}>
            <span>${c(p.text)}</span>
        </label>`}).join("")}</div>
    </fieldset>`).join("");return`<section class="page-intro">
        <a class="small" href="#course/${encodeURIComponent(a.slug)}">← ${c(a.title)}</a>
        <p class="tag" style="margin-top:1.3rem">${i.type==="exam"?"Ujian akhir":"Kuis"} · ${i.questions.length} soal</p>
        <h1 class="page-title">${c(i.title)}</h1>
        <p>${c(i.description||"Jawab pertanyaan untuk memeriksa pemahamanmu.")}</p>
    </section>
    <section class="panel">
        <p class="muted small">Nilai kelulusan ${i.passingGrade}%${i.durationMinutes?` · ${i.durationMinutes} menit`:""}. Jawaban dan nilai hanya disimpan di browser ini.</p>
        ${o?ce(i,o):""}
        <form id="quiz-form" data-course="${c(a.slug)}" data-quiz-index="${s}" ${o?"hidden":""}>
            ${u}
            <button class="button button-primary" type="submit">Kirim jawaban</button>
        </form>
        ${o?'<button class="button button-small" type="button" data-action="retry-quiz">Coba lagi</button>':""}
    </section>`}function me(){return`<section class="page-intro">
        <p class="tag">Ruang praktik</p><h1 class="page-title">Code Editor</h1>
        <p>Editor memakai Monaco. HTML dan CSS tampil di pratinjau terisolasi; JavaScript berjalan di Web Worker terpisah dengan batas waktu. PHP, Python, TypeScript, SQL, Bash, dan Dart hanya dapat diedit.</p>
        <div class="notice">Kode tidak dikirim ke server. Editor tidak menyediakan akses jaringan, sistem berkas, database, atau backend. Jangan masukkan data pribadi.</div>
    </section>
    <section class="editor-panel" aria-label="Code editor">
        <div class="editor-toolbar editor-main-toolbar">
            <label class="language-control" for="editor-language">Bahasa
                <select id="editor-language" class="search-input">${Object.entries(k).map(([e,a])=>`<option value="${e}">${a.label}${T.has(e)?"":" · editor saja"}</option>`).join("")}</select>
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
    </div>`}function ge(){return`<section class="page-intro"><p class="tag">Pencapaian</p><h1 class="page-title">Sertifikat</h1><p>Bagian ini hanya pratinjau; demo statis tidak menerbitkan sertifikat resmi.</p></section>
        <div class="certificate-sample"><p class="tag">CodeAcademy Indonesia · Contoh</p><h2>Sertifikat belajar</h2><p class="muted">Siswa Demo</p><p>Sertifikat resmi memerlukan akun pada aplikasi dengan backend.</p><span class="status-pill">Pratinjau saja</span></div>`}function he(){return`<section class="page-intro"><p class="tag">Paket belajar</p><h1 class="page-title">Materi Gratis</h1><p>Katalog demo ini hanya memuat materi gratis. Kursus Premium dan pembayaran tidak tersedia di versi statis.</p></section>
        <div class="grid stats-grid"><article class="stat"><span class="stat-label">Kursus gratis</span><strong class="stat-value">${v.length}</strong></article>
        <article class="stat"><span class="stat-label">Pelajaran</span><strong class="stat-value">${v.reduce((t,e)=>t+_(e).length,0)}</strong></article></div>
        <a class="button button-primary" href="#catalog">Jelajahi katalog gratis</a>`}function M(){return'<section class="empty-state"><h1>Halaman demo tidak ditemukan</h1><a href="#dashboard">Kembali ke dashboard</a></section>'}function V(){return location.hash.replace(/^#\/?/,"").split("/").filter(Boolean).map(t=>decodeURIComponent(t))}function fe(){B&&window.clearTimeout(B),j(),x==null||x.dispose(),x=null,f==null||f.dispose(),f=null;for(const t of P.values())t.dispose();P=new Map}function be(){return z||(z=Promise.all([S(()=>import("./chunks/editor.api-CkPZpDt_.js"),__vite__mapDeps([0,1]),import.meta.url),S(()=>import("./chunks/register-DZ1yAAgY.js"),__vite__mapDeps([2,3,0,1]),import.meta.url),S(()=>import("./chunks/register-BIE3DGAs.js"),__vite__mapDeps([4,3,0,1]),import.meta.url),S(()=>import("./chunks/register-bTnBWODg.js"),__vite__mapDeps([5,3,0,1]),import.meta.url),S(()=>import("./chunks/register-CbuyG0CG.js"),__vite__mapDeps([6,3,0,1]),import.meta.url),S(()=>import("./chunks/register-DbXYczrH.js"),__vite__mapDeps([7,3,0,1]),import.meta.url),S(()=>import("./chunks/register-C2LRTaHk.js"),__vite__mapDeps([8,3,0,1]),import.meta.url),S(()=>import("./chunks/register-CsqP5kvf.js"),__vite__mapDeps([9,3,0,1]),import.meta.url),S(()=>import("./chunks/register-Bowbfgw4.js"),__vite__mapDeps([10,3,0,1]),import.meta.url),S(()=>import("./chunks/register-CJK2I1Rb.js"),__vite__mapDeps([11,3,0,1]),import.meta.url)]).then(([t])=>(E=t,t)).catch(t=>{throw z=null,t})),z}function q(){const[t="home",e,a]=V();if(fe(),t==="home"){document.querySelector("#app").innerHTML=`<main class="landing">
            <p class="eyebrow">Demo publik · tanpa akun sungguhan</p>
            <h1>Belajar coding.<br><span>Bangun masa depan.</span></h1>
            <p class="lead">Jelajahi semua ${v.length} kursus gratis, materi lengkap, kuis, latihan, dan editor kode mandiri.</p>
            <a class="button button-primary" href="#dashboard">Buka demo siswa</a>
            <p class="fine-print">Simulasi statis untuk satu profil siswa. Tanpa password; progres hanya tersimpan di browser ini.</p>
        </main>`;return}const s={dashboard:()=>re(),catalog:()=>le(),course:()=>ue(e),lesson:()=>de(e,a),quiz:()=>pe(e,a),editor:()=>me(),certificates:()=>ge(),premium:()=>he()},i=["course","lesson","quiz"].includes(t)?"catalog":t,o=(s[t]??M)();document.querySelector("#app").innerHTML=oe(o,i),Se(t)}function L(t){const e=document.querySelector("#toast");e&&(e.textContent=t,e.hidden=!1,window.clearTimeout(L.timeout),L.timeout=window.setTimeout(()=>{e.hidden=!0},2800))}function K(t){!f||!k[t]||(h.editorDrafts[t]=f.getValue(),h.activeLanguage=t,C())}function A(){const t=document.querySelector("#editor-diagnostic"),e=f==null?void 0:f.getModel();if(!t||!e||!E)return;const a=E.editor.getModelMarkers({resource:e.uri}).filter(s=>s.severity===E.MarkerSeverity.Error).sort((s,i)=>s.startLineNumber-i.startLineNumber)[0];t.textContent=a?`Baris ${a.startLineNumber}, kolom ${a.startColumn}: ${a.message}`:"Pemeriksaan sintaks editor tidak tersedia pada demo statis."}function Z(t,e=""){const a=new DOMParser().parseFromString(t,"text/html"),s=[...a.querySelectorAll("style")].map(n=>n.textContent);a.querySelectorAll("script, iframe, object, embed, form, base, meta, link, svg, math").forEach(n=>n.remove()),a.querySelectorAll("*").forEach(n=>{for(const l of[...n.attributes]){const p=l.name.toLowerCase(),r=l.value.trim().toLowerCase();(p.startsWith("on")||["srcdoc","formaction","action","srcset"].includes(p)||["src","href","xlink:href"].includes(p)&&!(p==="href"&&r.startsWith("#"))&&!r.startsWith("data:image/"))&&n.removeAttribute(l.name)}});const i=[...s,e].map(n=>n.replace(/<\/style/gi,"<\\/style")).join(`
`),o="default-src 'none'; script-src 'none'; style-src 'unsafe-inline'; img-src data:; font-src data:; connect-src 'none'; object-src 'none'; frame-src 'none'; form-action 'none'; base-uri 'none'",u=a.body.innerHTML||"<main><h1>Pratinjau HTML/CSS</h1><p>Tulis HTML untuk melihat hasilnya.</p></main>";return`<!doctype html><html lang="id"><head><meta charset="utf-8"><meta http-equiv="Content-Security-Policy" content="${o}"><style>body{font-family:system-ui,sans-serif;padding:1rem}${i}</style></head><body>${u}</body></html>`}function ve(t){const e=[],a={"(":")","[":"]","{":"}"};let s="",i=-1,o=!1,u=!1,n=-1,l=!1;for(let d=0;d<t.length;d+=1){const g=t[d],b=t[d+1];if(u){g==="*"&&b==="/"&&(u=!1,d+=1);continue}if(s){o?o=!1:g==="\\"?o=!0:g===s&&(s="");continue}if(g==="/"&&b==="*"){u=!0,n=d,d+=1;continue}if(g==='"'||g==="'"){s=g,i=d;continue}if(Object.hasOwn(a,g)){g==="{"&&!e.some(({character:$})=>$==="("||$==="[")&&(l=!0),e.push({character:g,index:d});continue}if(g===")"||g==="]"||g==="}"){const $=e.pop();if(!$||a[$.character]!==g)return{message:`Tanda penutup ${g} tidak memiliki pasangan yang cocok.`,line:t.slice(0,d).split(/\r\n|\r|\n/).length}}}if(u)return{message:"Komentar CSS belum ditutup dengan */.",line:t.slice(0,n).split(/\r\n|\r|\n/).length};if(s)return{message:"String CSS belum ditutup.",line:t.slice(0,i).split(/\r\n|\r|\n/).length};if(e.length){const d=e.at(-1);return{message:`Blok CSS belum lengkap; tambahkan ${a[d.character]}.`,line:t.slice(0,d.index).split(/\r\n|\r|\n/).length}}if(!l)return{message:"Tulis setidaknya satu aturan CSS lengkap sebelum melihat pratinjau.",line:1};const p=new CSSStyleSheet;try{p.replaceSync(t)}catch(d){return{message:`CSS tidak dapat diproses: ${d.message}`,line:1}}const r=[],m=d=>{for(const g of d)g.type===CSSRule.STYLE_RULE&&r.push(g),g.cssRules&&m(g.cssRules)};return m(p.cssRules),!r.length||r.some(d=>d.style.length===0)?{message:"CSS harus memiliki aturan dengan deklarasi properti yang valid.",line:1}:null}function W(t=document.querySelector("#preview-frame")){t&&(t.srcdoc="")}function H(t){const e=document.querySelector("#runner-output");if(!e)return;const a=e.dataset.hasOutput==="true"?e.textContent:"";e.textContent=`${a}${a?`
`:""}${String(t).slice(0,3e3)}`.slice(0,8e3),e.dataset.hasOutput="true"}function j(){I&&window.clearTimeout(I),I=null,w==null||w.terminate(),w=null,R&&URL.revokeObjectURL(R),R=null}function ke(t){j();const a=`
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
    `,s=new Blob([a],{type:"text/javascript"});R=URL.createObjectURL(s),w=new Worker(R);const i=document.querySelector("#runner-output");i.textContent="Menjalankan JavaScript di Worker terisolasi…",i.dataset.hasOutput="true",document.querySelector("#editor-notice").textContent=`JavaScript berjalan tanpa akses DOM atau jaringan · batas ${J/1e3} detik.`,w.onmessage=o=>{var u,n,l;((u=o.data)==null?void 0:u.type)==="log"&&H(o.data.message),((n=o.data)==null?void 0:n.type)==="error"&&(H(`Error: ${o.data.message}`),document.querySelector("#editor-diagnostic").textContent=`Error JavaScript: ${o.data.message}`),((l=o.data)==null?void 0:l.type)==="done"&&(j(),i.textContent==="Menjalankan JavaScript di Worker terisolasi…"&&(i.textContent="Program selesai tanpa output."))},w.onerror=o=>{H(`Error JavaScript: ${o.message||"Sintaks kode tidak valid."}`),document.querySelector("#editor-diagnostic").textContent=`JavaScript gagal · baris ${o.lineno||"?"}`,j()},I=window.setTimeout(()=>{j(),H(`Eksekusi dihentikan setelah batas ${J/1e3} detik.`),document.querySelector("#editor-diagnostic").textContent="Eksekusi melewati batas waktu dan dihentikan."},J)}function $e(){const t=document.querySelector("#editor-language").value,e=(f==null?void 0:f.getValue())??"",a=document.querySelector("#preview-frame"),s=document.querySelector("#editor-notice"),i=document.querySelector("#editor-diagnostic");if(W(a),!e.trim()){s.textContent="Editor kosong. Tulis kode sebelum menjalankan.",i.textContent="Tidak ada kode untuk dipratinjau.";return}if(!T.has(t)){s.textContent=`${k[t].label} hanya tersedia sebagai editor; runner tidak disertakan pada GitHub Pages.`;return}if(j(),i.textContent="Pemeriksaan sintaks editor tidak tersedia pada demo statis.",t==="javascript"){ke(e);return}if(t==="html"){const n=ne(e);if(n){i.textContent=`Baris ${n.line??"?"}: ${n.message}`,s.textContent="Perbaiki struktur HTML sebelum membuka pratinjau.";return}a.srcdoc=Z(e),s.textContent="Pratinjau HTML/CSS diperbarui. Script dalam dokumen HTML dinonaktifkan.";return}const o=ve(e);if(o){i.textContent=`Baris ${o.line}: ${o.message}`,s.textContent="Perbaiki CSS sebelum membuka pratinjau.";return}const u='<!doctype html><html lang="id"><head><title>Pratinjau CSS</title></head><body><main><h1>Pratinjau CSS</h1><p>Ubah aturan CSS untuk mengubah tampilan halaman ini.</p><button type="button">Contoh tombol</button></main></body></html>';a.srcdoc=Z(u,e),s.textContent="Pratinjau CSS diperbarui."}async function ye(){const t=document.querySelector("#code-editor");if(!t||(await be(),!t.isConnected))return;const e=document.querySelector("#editor-language"),a=Object.hasOwn(k,h.activeLanguage)?h.activeLanguage:"html";e.value=a,P=new Map(Object.entries(k).map(([s,i])=>[s,E.editor.createModel(h.editorDrafts[s]??i.example,i.monacoLanguage??s)])),f=E.editor.create(t,{model:P.get(a),theme:"vs-dark",automaticLayout:!0,minimap:{enabled:!1},scrollBeyondLastLine:!1,lineNumbers:"on",tabSize:4,wordWrap:"on",fontSize:14,padding:{top:14,bottom:14}}),x=E.editor.onDidChangeMarkers(A),f.onDidChangeModelContent(()=>{window.clearTimeout(B),B=window.setTimeout(()=>K(e.value),250),W(),A()}),e.addEventListener("change",()=>{W(),K(h.activeLanguage),h.activeLanguage=e.value,C(),f.setModel(P.get(e.value));const s=T.has(e.value);document.querySelector('[data-action="run-code"]').disabled=!s,document.querySelector("#editor-notice").textContent=s?`${k[e.value].label} siap. Kode berjalan hanya pada fitur sandbox yang tersedia.`:`${k[e.value].label} hanya dapat diedit; runner memerlukan backend.`,A()}),document.querySelector('[data-action="run-code"]').addEventListener("click",$e),document.querySelector('[data-action="reset-code"]').addEventListener("click",()=>{const s=e.value;f.setValue(k[s].example),K(s),document.querySelector("#editor-notice").textContent="Contoh kode dipulihkan.",L("Contoh kode dipulihkan.")}),document.querySelector('[data-action="copy-code"]').addEventListener("click",async()=>{try{await navigator.clipboard.writeText(f.getValue()),L("Kode disalin ke clipboard.")}catch(s){console.error("Kode tidak dapat disalin ke clipboard.",s),L("Clipboard tidak tersedia. Pilih dan salin kode secara manual.")}}),document.querySelector('[data-action="download-code"]').addEventListener("click",()=>{const s=e.value,i=URL.createObjectURL(new Blob([f.getValue()],{type:"text/plain;charset=utf-8"})),o=document.createElement("a");o.href=i,o.download=`latihan.${k[s].extension}`,o.click(),window.setTimeout(()=>URL.revokeObjectURL(i),0)}),document.querySelector('[data-action="clear-output"]').addEventListener("click",()=>{j();const s=document.querySelector("#runner-output");s.textContent="Output dibersihkan.",s.dataset.hasOutput="false",document.querySelector("#editor-diagnostic").textContent="Belum ada diagnostik."}),document.querySelector('[data-action="run-code"]').disabled=!T.has(a),document.querySelector("#editor-notice").textContent=T.has(a)?`${k[a].label} siap.`:`${k[a].label} hanya dapat diedit; runner memerlukan backend.`,A()}function Se(t){if(document.querySelectorAll('[data-action="reset"]').forEach(e=>{e.addEventListener("click",()=>{h=structuredClone(D),C(),location.hash="#dashboard",q(),L("Progres dan draft demo sudah direset.")})}),document.querySelectorAll('[data-action="complete-lesson"]').forEach(e=>{e.addEventListener("click",()=>{const a=`${e.dataset.course}:${e.dataset.lesson}`;h.completedLessons.includes(a)||h.completedLessons.push(a),C(),q(),L("Progres tersimpan di browser ini.")})}),document.querySelectorAll('[data-action="edit-exercise"]').forEach(e=>{e.addEventListener("click",()=>{const a=Object.hasOwn(k,e.dataset.language)?e.dataset.language:"html";h.activeLanguage=a,h.editorDrafts[a]=e.dataset.code??k[a].example,C(),location.hash="#editor"})}),document.querySelectorAll('[data-action="retry-quiz"]').forEach(e=>{e.addEventListener("click",()=>{const[,a,s]=V();delete h.quizResults[`${a}:${s}`],C(),q()})}),t==="catalog"){const e=document.querySelector("#course-search"),a=document.querySelector("#course-category"),s=document.querySelector("#course-results"),i=document.querySelector("#course-count"),o=()=>{const u=e.value.trim().toLocaleLowerCase("id"),n=a.value,l=v.filter(p=>`${p.title} ${p.category} ${p.level}`.toLocaleLowerCase("id").includes(u)&&(!n||p.category===n));s.innerHTML=l.map(N).join("")||'<div class="empty-state">Kursus tidak ditemukan. Coba kata kunci atau kategori lain.</div>',i.textContent=`Menampilkan ${l.length} dari ${v.length} kursus gratis`};e.addEventListener("input",o),a.addEventListener("change",o),o()}if(t==="quiz"){const e=document.querySelector("#quiz-form");e&&e.addEventListener("submit",a=>{a.preventDefault();const[,s,i]=V(),o=v.find(d=>d.slug===s),u=o==null?void 0:o.quizzes[Number(i)];if(!o||!u)return;const n=new FormData(e),l=u.questions.map((d,g)=>{const b=n.get(`question-${g}`);return b===null?-1:Number(b)}),p=u.questions.reduce((d,g)=>d+g.points,0),r=u.questions.reduce((d,g,b)=>{var $;return d+(($=g.options[l[b]])!=null&&$.correct?g.points:0)},0),m=p?Math.round(r/p*100):0;h.quizResults[`${o.slug}:${i}`]={score:m,answers:l},C(),q(),L("Jawaban kuis dinilai di browser ini.")})}t==="editor"&&ye().catch(e=>{console.error("Editor statis gagal disiapkan.",e);const a=document.querySelector("#editor-notice");a&&(a.textContent=`Editor gagal dimuat: ${e.message}`)})}async function Le(){const t=await fetch("./static-demo-content.json");if(!t.ok)throw new Error(`Materi kursus gagal dimuat (HTTP ${t.status}).`);const e=await t.json();if(e.version!==1||!Array.isArray(e.courses)||e.courses.length===0)throw new Error("Berkas materi kursus tidak berisi kurikulum statis yang valid.");v=e.courses,q()}window.addEventListener("hashchange",q);Le().catch(t=>{console.error("Demo statis tidak dapat dimulai.",t),document.querySelector("#app").innerHTML=`<main class="landing">
        <p class="eyebrow">Materi demo tidak tersedia</p>
        <h1>Gagal memuat kurikulum.</h1>
        <p class="lead">${c(t.message)} Muat ulang halaman atau laporkan masalah pada repositori.</p>
    </main>`});export{S as _};
