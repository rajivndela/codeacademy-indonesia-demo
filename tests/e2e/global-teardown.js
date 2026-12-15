import { rmSync } from 'node:fs';
import { e2eDatabasePath } from './test-database.js';

export default function globalTeardown() {
    for (const suffix of ['', '-journal', '-shm', '-wal']) {
        rmSync(`${e2eDatabasePath}${suffix}`, { force: true });
    }
}
