import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/portfolio/style.css',
                'resources/css/portfolio/detail.css',
                'resources/js/portfolio/script.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        cssMinify: true,
        minify: 'esbuild',
        rollupOptions: {
            output: {
                manualChunks: {
                    portfolio: ['resources/js/portfolio/script.js'],
                },
            },
        },
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
