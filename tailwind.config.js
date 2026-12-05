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
                    DEFAULT: '#0E0D0C',
                    soft: '#181614',
                    elevated: '#221E1B',
                    border: '#2E2824',
                },
                alabaster: {
                    DEFAULT: '#FAF8F5',
                    pure: '#FFFFFF',
                    muted: '#F2ECE4',
                },
                coco: {
                    50: '#F9F6F2',
                    100: '#EDE5DC',
                    200: '#DBCBB9',
                    300: '#C8A98E',
                    400: '#A98160',
                    500: '#8A5F40',
                    600: '#6F4E37',
                    700: '#573D2B',
                    800: '#4A3525',
                    900: '#312218',
                },
                sage: '#2F6B4F',
                terracotta: '#B44332',
                amberwarm: '#B87A28',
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
