import { expect, test } from '@playwright/test';

async function signInAsStudent(page) {
    await page.goto('/login');
    await page.getByLabel('Email').fill('siswa@codeacademy.test');
    await page.locator('input[name="password"]').fill('password');
    await page.getByRole('button', { name: 'Masuk' }).click();
    await expect(page).toHaveURL(/\/siswa\/dashboard$/);
}

async function replaceEditorCode(page, code) {
    const editor = page.locator('#codeEditor');
    await editor.scrollIntoViewIfNeeded();
    await editor.click({ position: { x: 120, y: 80 }, force: true });
    await page.keyboard.press('Control+A');
    await page.keyboard.press('Backspace');
    if (code) await page.keyboard.insertText(code);
}

test('HTML preview supports button interaction and reports malformed tags without browser repair', async ({ page }) => {
    await signInAsStudent(page);
    await page.goto('/siswa/editor');
    await expect(page.locator('#previewPanel')).toBeHidden();

    await page.getByRole('button', { name: 'Jalankan' }).click();
    await expect(page.locator('#previewPanel')).toBeVisible();
    const preview = page.frameLocator('#preview');
    await expect(preview.locator('#demo')).toHaveText('Klik saya');
    await preview.locator('#demo').click();
    await expect(preview.locator('#output')).toHaveText('Tombol berhasil digunakan!');
    await expect(page.locator('#runnerOutput')).toContainText('Tombol berhasil digunakan!');

    await replaceEditorCode(page, '<main>\n    <h1>Judul belum ditutup\n</main>');
    await page.getByRole('button', { name: 'Jalankan' }).click();
    await expect(page.locator('#previewPanel')).toBeHidden();
    await expect(page.locator('#runnerOutput')).toContainText('Tag <h1> harus ditutup sebelum </main>.');
    await expect(page.locator('#runnerOutput')).toContainText('3 |         </main>');
});

test('clearing editor code clears previous preview and does not report success', async ({ page }) => {
    await signInAsStudent(page);
    await page.goto('/siswa/editor');
    await page.getByRole('button', { name: 'Jalankan' }).click();
    await expect(page.locator('#previewPanel')).toBeVisible();

    await replaceEditorCode(page, '');
    await page.getByRole('button', { name: 'Jalankan' }).click();
    await expect(page.locator('#previewPanel')).toBeHidden();
    await expect(page.locator('#runnerOutput')).toContainText('Tidak ada kode untuk dijalankan.');
    await expect(page.locator('#runnerOutput')).not.toContainText('Program berjalan dengan sukses.');
});
