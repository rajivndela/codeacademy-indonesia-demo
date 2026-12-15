import { defineConfig } from '@playwright/test';
import { e2eDatabasePath } from './tests/e2e/test-database.js';

const baseURL = 'http://127.0.0.1:8137';

export default defineConfig({
    testDir: './tests/e2e',
    testMatch: '**/*.spec.js',
    fullyParallel: false,
    reporter: 'list',
    globalTeardown: './tests/e2e/global-teardown.js',
    use: {
        baseURL,
        headless: true,
        screenshot: 'only-on-failure',
        trace: 'retain-on-failure',
    },
    webServer: {
        command: 'node tests/e2e/prepare-database.js && php artisan serve --host 127.0.0.1 --port 8137',
        url: baseURL,
        timeout: 120_000,
        reuseExistingServer: false,
        env: {
            APP_ENV: 'testing',
            DB_CONNECTION: 'sqlite',
            DB_DATABASE: e2eDatabasePath,
            CACHE_STORE: 'array',
            SESSION_DRIVER: 'cookie',
            QUEUE_CONNECTION: 'sync',
            MAIL_MAILER: 'array',
            APP_URL: baseURL,
        },
    },
});
