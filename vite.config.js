import { defineConfig, loadEnv } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), '');
    const bindHost = env.VITE_BIND_HOST || '127.0.0.1';
    const publicHost = env.VITE_HMR_HOST || 'localhost';
    const useHttps = env.VITE_DEV_HTTPS === 'true';
    const port = Number(env.VITE_PORT || 5173);

    return {
        server: {
            // Bind host (internal): can be 0.0.0.0 for tunnels, but never exposed to browser URLs.
            host: bindHost,
            port,
            strictPort: true,
            https: useHttps,
            hmr: {
                // Public host used by @vite/client in browser.
                host: publicHost,
                protocol: useHttps ? 'wss' : 'ws',
                clientPort: useHttps ? 443 : port,
            },
            watch: {
                ignored: ['**/storage/framework/views/**'],
            },
        },
        plugins: [
            tailwindcss(), // 1. Procesa el CSS primero
            laravel({      // 2. Inyecta en el ecosistema Laravel
                input: ['resources/css/app.css', 'resources/js/app.js'],
                refresh: true,
            }),
        ],  
    };
});
