import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from 'path';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // admin
                'resources/sources/admin/style.scss',

                // home public
                'resources/sources/main/home-first-view.scss',
                'resources/sources/main/home-non-first-view.scss',

                // category-blog public
                'resources/sources/main/category-blog-first-view.scss',
                'resources/sources/main/category-blog-non-first-view.scss',

                // exchange public
                'resources/sources/main/exchange-first-view.scss',
                'resources/sources/main/exchange-non-first-view.scss',

                // page public
                'resources/sources/main/page-first-view.scss',
                'resources/sources/main/page-non-first-view.scss',

                // post public
                'resources/sources/main/post-first-view.scss',
                'resources/sources/main/post-non-first-view.scss',

                // company public
                'resources/sources/main/company-first-view.scss',
                'resources/sources/main/company-non-first-view.scss',

                // company detail public
                'resources/sources/main/company-detail-first-view.scss',
                'resources/sources/main/company-detail-non-first-view.scss',

                // user post
                'resources/sources/main/user-first-view.scss',
                'resources/sources/main/user-non-first-view.scss',

                // reset password
                'resources/sources/main/reset-password-first-view.scss',
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '@': path.resolve(__dirname, 'resources'),
        },
    },
    build: {
        outDir: 'public/build',
        assetsDir: 'assets',
        manifest: 'manifest.json', // Chỉ định tên và vị trí file manifest
        rollupOptions: {
            output: {
                entryFileNames: 'assets/[name].js',
                chunkFileNames: 'assets/[name].js',
                assetFileNames: ({ name }) => {
                    if (/\.css$/.test(name ?? '')) {
                        return 'assets/[name].css';
                    }
                    return 'assets/[name].[ext]';
                },
            },
        },
    },
    // css: {
    //     preprocessorOptions: {
    //         scss: {
    //             additionalData: `@import "@/sources/main/_variables";`,
    //         },
    //     },
    // },
});