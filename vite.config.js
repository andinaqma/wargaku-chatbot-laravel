import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                // 'resources/js/*',
                'resources/js/app.js',
                'resources/js/monitoring/pengaduan-masyarakat.js'
            ],
            refresh: true,
        }),
    ],
    // server: {
    //     host: true,
    // },
});
