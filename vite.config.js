import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    // resolve: {
    //     alias: [
    //         {
    //             // this alias it to allow us to include fontello icons
    //             find: "../font",
    //             replacement: path.resolve(__dirname, "public/font"),
    //         },
    //     ],
    // },
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/css/font.css",
                "resources/js/app.js",
                // "resources/css/filament.css",
            ],
            refresh: true,
        }),
    ],
});
