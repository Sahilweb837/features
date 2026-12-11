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
                    DEFAULT: '#241A14',
                    soft: '#30231C',
                    elevated: '#3E2C23',
                    border: '#594236',
                },
                alabaster: {
                    DEFAULT: '#F5E9D8',
                    pure: '#FFF9F1',
                    muted: '#EEDCC6',
                },
                coco: {
                    50: '#FCF7EF',
                    100: '#F5E9D8',
                    200: '#E9D7C1',
                    300: '#D5BFA4',
                    400: '#B69B7C',
                    500: '#92775B',
                    600: '#735A43',
                    700: '#594236',
                    800: '#3E2C23',
                    900: '#2A1D17',
                },
                brandblue: {
                    DEFAULT: '#2FA4D7',
                    dark: '#217EAA',
                    light: '#A9DDF1',
                },
                brandorange: {
                    DEFAULT: '#E76F2E',
                    dark: '#B44D1B',
                    light: '#F6B087',
                },
                sage: '#217EAA',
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
