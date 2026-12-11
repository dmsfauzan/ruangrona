import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    50: '#ecf5ff',
                    100: '#d9ebff',
                    200: '#bcdcff',
                    300: '#8ec6ff',
                    400: '#59a6ff',
                    500: '#1b84ff',
                    600: '#0a6ae0',
                    700: '#0a54b4',
                    800: '#0e478f',
                    900: '#123d76',
                },
                surface: '#f6f7f9',
            },
            boxShadow: {
                card: '0 1px 2px 0 rgb(15 23 42 / 0.06)',
                dropdown: '0 12px 32px -12px rgb(15 23 42 / 0.25)',
            },
        },
    },

    plugins: [forms],
};
