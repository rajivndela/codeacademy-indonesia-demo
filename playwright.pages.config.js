import { defineConfig } from '@playwright/test';

const baseURL = 'http://127.0.0.1:8141';

export default defineConfig({
    testDir: './tests/pages',
    testMatch: '**/*.spec.js',
    fullyParallel: true,
    reporter: 'list',
    use: {
        baseURL,
        headless: true,
    },
    webServer: {
        command: 'php -S 127.0.0.1:8141 -t .',
        url: baseURL,
        timeout: 15_000,
        reuseExistingServer: false,
    },
});
