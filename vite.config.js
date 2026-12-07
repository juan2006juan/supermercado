import { defineConfig, loadEnv } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig(({ mode }) => {
    // Cargar las variables de entorno
    const env = loadEnv(mode, process.cwd(), '');
    
    return {
        plugins: [
            laravel({
                input: ['resources/css/app.css', 'resources/js/app.js'],
                refresh: true,
            }),
        ],
        server: {
            watch: {
                ignored: ['**/storage/framework/views/**'],
            },
        },
        // Forzamos a que use HTTPS si estamos en el servidor
        base: env.APP_ENV === 'production' ? 'https://trustworthy-possibility-production-a4f894a5.up.railway.app/build/' : '/build/',
    };
});