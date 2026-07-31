import defaultTheme from "tailwindcss/defaultTheme";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ["Inter", ...defaultTheme.fontFamily.sans],
                display: ["Fraunces", ...defaultTheme.fontFamily.serif],
            },
            colors: {
                main: {
                    100: "#EAEDF5",
                    200: "#C9D1E5",
                    300: "#9FACD1",
                    400: "#7381B5",
                    500: "#4C5B96",
                    600: "#37456F",
                    700: "#2B3759",
                    800: "#1F2841",
                    900: "#141A2C",
                },
                accent: {
                    100: "#FBF3DF",
                    200: "#F3E0AC",
                    300: "#E9CB79",
                    400: "#DDB44C",
                    500: "#C99A2E",
                    600: "#A97F1F",
                    700: "#8A6518",
                    800: "#6C4E13",
                    900: "#4E380D",
                },
            },
        },
        screens: {
            sm: "640px",
            md: "768px",
            lg: "1024px",
            xl: "1280px",
            "2xl": "1536px",
        },
    },
    plugins: [],
};