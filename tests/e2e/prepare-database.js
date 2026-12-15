import { spawnSync } from 'node:child_process';
import { existsSync, mkdirSync, rmSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import { e2eDatabasePath } from './test-database.js';

if (existsSync(e2eDatabasePath)) {
    throw new Error(`Refusing to overwrite existing E2E database: ${e2eDatabasePath}`);
}

mkdirSync(path.dirname(e2eDatabasePath), { recursive: true });
writeFileSync(e2eDatabasePath, '', { flag: 'wx' });

const result = spawnSync('php', ['artisan', 'migrate:fresh', '--seed', '--force'], {
    cwd: process.cwd(),
    env: process.env,
    encoding: 'utf8',
    stdio: 'inherit',
});

if (result.error || result.status !== 0) {
    rmSync(e2eDatabasePath, { force: true });
    throw result.error || new Error(`E2E database setup exited with ${result.status}.`);
}
