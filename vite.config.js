import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/activities/forms.js',
                'resources/js/activities/index.js',
                'resources/js/dashboard/index.js',
                'resources/js/lots/index.js',
                'resources/js/map/index.js',
                'resources/js/users/forms.js',
                'resources/js/users/index.js',
            ],
            refresh: true,
        }),
    ],
});
