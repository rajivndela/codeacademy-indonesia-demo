import { expect, test } from '@playwright/test';

test.beforeEach(async ({ page }) => {
    await page.goto('/');
    await page.evaluate(() => localStorage.removeItem('codeacademy-static-demo-v1'));
    await page.reload();
});

test('opens the student demo without real credentials', async ({ page }) => {
    await expect(page.getByRole('heading', { name: 'Belajar coding. Bangun masa depan.' })).toBeVisible();
    await page.getByRole('link', { name: 'Buka demo siswa' }).click();
    await expect(page.getByRole('heading', { name: 'Selamat datang, Siswa Demo' })).toBeVisible();
    await expect(page.getByText('Tidak ada akun sungguhan', { exact: false }).first()).toBeVisible();
});

test('filters the catalog and opens a course outline', async ({ page }) => {
    await page.goto('/#catalog');
    await page.getByRole('searchbox', { name: 'Cari kursus' }).fill('Python');
    await expect(page.locator('[data-course="python"]')).toBeVisible();
    await expect(page.locator('[data-course="javascript"]')).toHaveCount(0);
    await page.getByRole('link', { name: 'Buka kursus' }).click();
    await expect(page.getByRole('heading', { name: 'Python Dasar' })).toBeVisible();
});

test('saves lesson progress in this browser across reloads', async ({ page }) => {
    await page.goto('/#lesson/html-css/1');
    await page.getByRole('button', { name: 'Tandai selesai' }).click();
    await expect(page.getByRole('button', { name: 'Pelajaran selesai' })).toBeVisible();
    await page.reload();
    await expect(page.getByRole('button', { name: 'Pelajaran selesai' })).toBeVisible();
    await page.goto('/#dashboard');
    await expect(page.getByText('2/3 · 67%')).toBeVisible();
});

test('previews markup without executing scripts or inline handlers', async ({ page }) => {
    await page.goto('/#editor');
    await page.locator('#editor-code').fill('<h1>Pratinjau aman</h1><script>document.body.innerHTML = "tidak aman"</script><button onclick="alert(1)">Klik</button>');
    await page.getByRole('button', { name: 'Jalankan pratinjau' }).click();
    const preview = page.frameLocator('#preview-frame');
    await expect(preview.getByRole('heading', { name: 'Pratinjau aman' })).toBeVisible();
    await expect(preview.locator('script')).toHaveCount(0);
    await expect(preview.locator('button')).not.toHaveAttribute('onclick', 'alert(1)');
});
