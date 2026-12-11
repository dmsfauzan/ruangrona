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
                    50: '#f2f5ec',
                    100: '#e2ead6',
                    200: '#c8d6b0',
                    300: '#a9bf88',
                    400: '#859559',
                    500: '#5c7a45',
                    600: '#3f6234',
                    700: '#2e5530',
                    800: '#254527',
                    900: '#1a321d',
                },
                accent: {
                    50: '#fbf0eb',
                    100: '#f5dbd0',
                    200: '#e9bca8',
                    300: '#d99a7d',
                    400: '#ce8465',
                    500: '#be6949',
                    600: '#a45438',
                    700: '#87432c',
                    800: '#6e3724',
                    900: '#4e281a',
                },
                sun: {
                    50: '#fef7e9',
                    100: '#fdeccb',
                    200: '#fbdda3',
                    300: '#f8cd7b',
                    400: '#f4be63',
                    500: '#f1b059',
                    600: '#d99538',
                    700: '#b0772b',
                    800: '#8a5c23',
                    900: '#62421a',
                },
                surface: '#f6f0e5',
            },
            boxShadow: {
                card: '0 1px 2px 0 rgb(15 23 42 / 0.06)',
                dropdown: '0 12px 32px -12px rgb(15 23 42 / 0.25)',
            },
        },
    },

    plugins: [forms],
};
