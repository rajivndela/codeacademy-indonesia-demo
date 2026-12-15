import os from 'node:os';
import path from 'node:path';

export const e2eDatabasePath = path.join(os.tmpdir(), 'codeacademy-e2e-24eca69e.sqlite');
