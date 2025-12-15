import {
    defineConfig,
    loadEnv,
} from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from "@tailwindcss/vite";

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), '');
    const host = env.VITE_HOST ?? '0.0.0.0';
    const port = Number(env.VITE_PORT ?? '5173');
    const appUrl = env.APP_URL ?? 'http://localhost';
    const fallbackHostname = (() => {
        try {
            return new URL(appUrl).hostname;
        } catch {
            return 'localhost';
        }
    })();
    const hmrHost = env.VITE_HMR_HOST ?? fallbackHostname;
    const hmrPort = Number(env.VITE_HMR_PORT ?? port);
    const hmrProtocol = env.VITE_HMR_PROTOCOL ?? (appUrl.startsWith('https') ? 'wss' : 'ws');

    return {
        plugins: [
            laravel({
                input: [
                    'resources/css/app.css',
                    'resources/js/app.js',
                    'resources/js/realtime.js',
                    'resources/js/staff-dashboard.js',
                    'resources/js/manager-analytics.js',
                    'resources/js/supervisor-dashboard.js',
                    'resources/js/supervisor-players.js',
                    'resources/js/supervisor-schedules.js',
                    'resources/js/supervisor-attendance.js',
                    'resources/js/client-floor1-login.js',
                    'resources/js/client-floor2-login.js',
                ],
                refresh: true,
            }),
            tailwindcss(),
        ],
        server: {
            cors: true,
            host,
            port,
            strictPort: true,
            hmr: {
                host: hmrHost,
                port: hmrPort,
                protocol: hmrProtocol,
            },
        },
        preview: {
            host,
            port,
        },
    };
});