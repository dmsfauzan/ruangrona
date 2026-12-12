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
                    50: '#eff8ff',
                    100: '#dbeeff',
                    200: '#bfe0ff',
                    300: '#93ccff',
                    400: '#60adff',
                    500: '#1b84ff',
                    600: '#0967db',
                    700: '#0752b2',
                    800: '#0b468f',
                    900: '#0e3c76',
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
