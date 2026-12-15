import { expect, test } from '@playwright/test';

test('invalid login is rejected; student profile changes persist and roles remain isolated', async ({ page }) => {
    await page.goto('/login');
    await page.getByLabel('Email').fill('unknown@example.test');
    await page.locator('input[name="password"]').fill('wrong-password');
    await page.getByRole('button', { name: 'Masuk' }).click();
    await expect(page).toHaveURL(/\/login$/);

    await page.getByLabel('Email').fill('siswa@codeacademy.test');
    await page.locator('input[name="password"]').fill('password');
    await page.getByRole('button', { name: 'Masuk' }).click();
    await expect(page).toHaveURL(/\/siswa\/dashboard$/);
    await expect(page.getByRole('heading', { name: /Selamat datang, Siswa Demo/ })).toBeVisible();

    const updatedName = `Siswa E2E ${Date.now()}`;
    await page.goto('/profile');
    await page.getByLabel('Nama').fill(updatedName);
    await page.locator('form').filter({ has: page.locator('#name') })
        .getByRole('button', { name: 'Simpan' }).click();
    await expect(page.getByLabel('Nama')).toHaveValue(updatedName);
    await page.reload();
    await expect(page.getByLabel('Nama')).toHaveValue(updatedName);

    const forbiddenResponse = await page.goto('/admin/dashboard');
    expect(forbiddenResponse?.status()).toBe(403);
});

test('administrator and instructor sign in to their own dashboards', async ({ page }) => {
    const accounts = [
        {
            email: 'admin@codeacademy.test',
            url: /\/admin\/dashboard$/,
            heading: 'Dashboard Administrator',
        },
        {
            email: 'instruktur@codeacademy.test',
            url: /\/instruktur\/dashboard$/,
            heading: 'Dashboard Instruktur',
        },
    ];

    for (const account of accounts) {
        await page.goto('/login');
        await page.getByLabel('Email').fill(account.email);
        await page.locator('input[name="password"]').fill('password');
        await page.getByRole('button', { name: 'Masuk' }).click();
        await expect(page).toHaveURL(account.url);
        await expect(page.getByRole('heading', { name: account.heading })).toBeVisible();
        await page.context().clearCookies();
    }
});
