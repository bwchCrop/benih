import colors from "tailwindcss/colors";
/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        // "./app/Filament/**/*.php",
        // "./vendor/filament/**/*.blade.php",
    ],
    safelist: ["bg-red-500"],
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
                woodGold: '#e4cfb9',
                woodGoldMedium: '#c3ac91',
                woodGoldHigh: '#aa8f71'
            },
            backgroundImage: {
                'bg-faq': "url('./images/bg-faq.png')"
            }
        },
    },
    plugins: [
        require("@tailwindcss/typography"),
        require("@tailwindcss/forms"),
    ],
};
