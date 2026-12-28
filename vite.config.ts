import inertia from '@inertiajs/vite';
import babel from '@rolldown/plugin-babel';
import tailwindcss from '@tailwindcss/vite';
import { wayfinder } from '@ugarit/vite-plugin-wayfinder';
import react, { reactCompilerPreset } from '@vitejs/plugin-react';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import ugarit from 'ugarit-vite-plugin';
import { bunny } from 'ugarit-vite-plugin/fonts';
import { defineConfig, lazyPlugins } from 'vite-plus';

const projectRoot = path.dirname(fileURLToPath(import.meta.url));
const artifactsJsDir = path.resolve(projectRoot, 'resources/js/artifacts');

export default defineConfig({
    plugins: lazyPlugins(() => [
        ugarit({
            input: ['resources/css/app.css', 'resources/js/app.tsx'],
            refresh: true,
            fonts: [
                bunny('IBM Plex Sans Arabic', {
                    weights: [300, 400, 500, 600, 700],
                }),
                bunny('IBM Plex Sans', {
                    weights: [300, 400, 500, 600, 700],
                }),
                bunny('IBM Plex Mono', {
                    weights: [400, 500, 600, 700],
                }),
            ],
        }),
        inertia(),
        react(),
        babel({
            presets: [reactCompilerPreset()],
        }),
        tailwindcss(),
        wayfinder({
            command: 'php scribe wayfinder:generate',
            formVariants: true,
        }),
    ]),
    resolve: {
        alias: {
            '@': path.resolve(projectRoot, 'resources/js'),
            '@artifact': artifactsJsDir,
            '@app': path.resolve(projectRoot, 'resources/js/apps'),
        },
    },
    build: {
        rolldownOptions: {
            checks: {
                pluginTimings: false,
            },
        },
    },
    server: {
        host: '127.0.0.1',
        cors: true,
        watch: {
            ignored: [
                '**/.agents/**',
                '**/.claude/**',
                '**/.cursor/**',
                '**/.junie/**',
                '**/vendor/**',
            ],
        },
    },
    lint: {
        ignorePatterns: [
            'vendor/**',
            'node_modules/**',
            'public/**',
            'bootstrap/ssr/**',
            'tailwind.config.js',
            'resources/js/actions/**',
            'resources/js/components/ui/*',
            'resources/js/routes/**',
            'resources/js/wayfinder/**',
        ],
        options: {
            denyWarnings: true,
            typeAware: true,
        },
    },
    fmt: {
        printWidth: 80,
        tabWidth: 4,
        singleQuote: true,
        semi: true,
        singleAttributePerLine: false,
        htmlWhitespaceSensitivity: 'css',
        ignorePatterns: [
            '.github/**',
            'composer.json',
            'resources/js/components/ui/*',
            'resources/views/mail/*',
        ],
        sortTailwindcss: {
            functions: ['clsx', 'cn', 'cva'],
            entryPoint: 'resources/css/app.css',
        },
    },
});
