/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                obsidian: {
                    DEFAULT: '#10231c',
                    soft: '#192e25',
                    elevated: '#203b30',
                    border: '#395448',
                },
                alabaster: {
                    DEFAULT: '#f1f7f3',
                    pure: '#ffffff',
                    muted: '#e3f4e9',
                },
                coco: {
                    50: '#f8fbf9',
                    100: '#f1f7f3',
                    200: '#d9e6dd',
                    300: '#bdd4c4',
                    400: '#829d8e',
                    500: '#607c6c',
                    600: '#486355',
                    700: '#395448',
                    800: '#203b30',
                    900: '#12281e',
                },
                brandblue: {
                    DEFAULT: '#11804e',
                    dark: '#126f47',
                    light: '#a7efc2',
                },
                brandorange: {
                    DEFAULT: '#E76F2E',
                    dark: '#B44D1B',
                    light: '#F6B087',
                },
                sage: '#126f47',
                terracotta: '#B44D1B',
                amberwarm: '#E76F2E',
            },
            fontFamily: {
                serif: ['"Instrument Serif"', 'Georgia', 'serif'],
                sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                mono: ['"JetBrains Mono"', 'monospace'],
            },
        },
    },
    plugins: [],
};
