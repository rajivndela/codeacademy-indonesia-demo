import { defineConfig } from 'vite';
import { resolve } from 'node:path';

export default defineConfig({
    base: './',
    publicDir: false,
    build: {
        outDir: 'static-demo-assets',
        emptyOutDir: true,
        assetsInlineLimit: 0,
        rollupOptions: {
            input: resolve(process.cwd(), 'static-demo.js'),
            output: {
                entryFileNames: 'static-demo.js',
                chunkFileNames: 'chunks/[name]-[hash].js',
                assetFileNames: 'assets/[name][extname]',
            },
        },
    },
    worker: {
        format: 'es',
    },
});
