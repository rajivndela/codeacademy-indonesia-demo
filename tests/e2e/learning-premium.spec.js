import { expect, test } from '@playwright/test';

test('student enrollment and lesson progress persist; premium pricing is visible', async ({ page }) => {
    await page.goto('/login');
    await page.getByLabel('Email').fill('siswa@codeacademy.test');
    await page.locator('input[name="password"]').fill('password');
    await page.getByRole('button', { name: 'Masuk' }).click();
    await expect(page).toHaveURL(/\/siswa\/dashboard$/);

    await page.goto('/kursus/html-fundamental-dari-nol');
    await expect(page.getByRole('heading', { name: 'HTML Fundamental dari Nol' })).toBeVisible();
    await page.getByRole('button', { name: 'Daftar kursus gratis' }).click();
    await expect(page.getByRole('link', { name: /Mulai belajar/ })).toBeVisible();
    await page.getByRole('link', { name: /Mulai belajar/ }).click();
    await expect(page.getByRole('heading', { name: 'Pengenalan HTML' })).toBeVisible();

    await page.getByRole('button', { name: 'Tandai Selesai & Lanjut' }).click();
    await page.goto('/siswa/dashboard');
    await expect(page.getByText(/1 dari \d+ pelajaran selesai/)).toBeVisible();

    await page.goto('/siswa/premium');
    await expect(page.getByText('Rp50.000')).toBeVisible();
    await expect(page.getByText('Rp500.000')).toBeVisible();
});
