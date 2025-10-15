// vite.config.js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import path from 'path';
import { resolve } from 'path'
import Components from 'unplugin-vue-components/vite'
import { BootstrapVueNextResolver } from 'bootstrap-vue-next'

export default defineConfig({
    server: {
        hmr: {
            host: 'localhost',
        },
        fs: {
            allow: [path.resolve(__dirname)],
            cachedChecks: false
        },
        watch: {
            usePolling: true
        }
    },
    css: {
        preprocessorOptions: {
          scss: {
            api: 'modern-compiler',
          },
        },
    },
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/app.js',
                'resources/sass/admin.scss',
                'resources/js/admin.js',
            ],
            refresh: true,
        }),
        vue({
            reactivityTransform: true,
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
            hot: true,

        }),
        Components({
            resolvers: [BootstrapVueNextResolver()],
        }),
    ],
    resolve: {
        extensions: ['.js', '.vue', '.json'],
        alias: {
            '@admin': path.resolve(__dirname, 'resources/js/admin'),
            '~coreui': resolve(__dirname, 'node_modules/@coreui/coreui'),
        }
    },

});