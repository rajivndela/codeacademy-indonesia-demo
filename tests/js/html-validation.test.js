import assert from 'node:assert/strict';
import test from 'node:test';
import { validateHtmlStructure } from '../../resources/js/html-validation.js';

test('accepts complete HTML with void elements and raw script content', () => {
    const source = `<!doctype html>
<html lang="id">
<head><title>Belajar</title></head>
<body>
    <main>
        <img src="photo.png" alt="Foto">
        <p data-label="a > b">Materi</p>
        <script>const text = '<div>'; console.log(text);</script>
        <style>.sample::after { content: "<"; }</style>
    </main>
</body>
</html>`;

    assert.equal(validateHtmlStructure(source), null);
});

test('reports an unclosed element at its opening line', () => {
    const result = validateHtmlStructure('<main>\n    <section>\n        <p>Belajar');

    assert.deepEqual(result, {
        message: 'Tag <p> belum ditutup.',
        line: 3,
    });
});

test('reports a mismatched closing tag instead of letting the browser repair it', () => {
    const result = validateHtmlStructure('<main>\n    <p>Belajar\n</main>');

    assert.deepEqual(result, {
        message: 'Tag <p> harus ditutup sebelum </main>.',
        line: 3,
    });
});

test('reports unmatched closing tags and incomplete comments', () => {
    assert.equal(
        validateHtmlStructure('<main></section>')?.message,
        'Tag penutup </section> tidak memiliki tag pembuka yang cocok.',
    );
    assert.equal(
        validateHtmlStructure('<main><!-- catatan')?.message,
        'Komentar HTML belum ditutup dengan -->.',
    );
});

test('reports incomplete quoted attributes and invalid self-closing non-void tags', () => {
    assert.match(
        validateHtmlStructure('<button title="belum selesai>')?.message ?? '',
        /Tag pembuka <button> belum lengkap/,
    );
    assert.equal(
        validateHtmlStructure('<section/>')?.message,
        'Tag <section/> tidak dapat menutup dirinya sendiri di HTML; gunakan </section>.',
    );
});
