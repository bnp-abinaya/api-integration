import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from "path";
import vue from "@vitejs/plugin-vue";

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/scss/app.scss', 'resources/js/app.js'],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: {
        alias: {
            "@": "/resources/js",
            "@views": "/resources/js/views",
            "@components": "/resources/js/components",
            vue: "vue/dist/vue.esm-bundler.js",
            "~bootstrap": path.resolve(
                __dirname,
                "node_modules/bootstrap/scss/bootstrap"
            ),
          
        },
    },
   
    server: {
        proxy: {
            "/images": {
                target: "http://localhost:8000",
                changeOrigin: true,
                rewrite: (path) => path.replace(/^\/images/, "/images"),
            },
        },
    },
});
