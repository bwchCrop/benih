import colors from "tailwindcss/colors";
import forms from "@tailwindcss/forms";
import typography from "@tailwindcss/typography";

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        // "./app/Filament/**/*.php",
        // "./vendor/filament/**/*.blade.php",
    ],
    // safelist: ["bg-red-500"],
    theme: {
        extend: {
            fontFamily: {
                museoSans: "MuseoSans",
                lato: "lato",
            },
            colors: {
                danger: colors.rose,
                primary: colors.blue,
                success: colors.green,
                warning: colors.yellow,
            },
        },
    },
    plugins: [forms, typography],
};
