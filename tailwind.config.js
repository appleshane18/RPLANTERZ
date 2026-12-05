import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './public/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                display: ['"Bricolage Grotesque"', 'Georgia', 'serif'],
            },
            colors: {
                agri: {
                    50: '#edf8ef',
                    100: '#d8efdc',
                    200: '#b5dfbd',
                    500: '#2e7d32',
                    600: '#24813a',
                    700: '#176b31',
                    800: '#104c29',
                    900: '#0a3820',
                },
                field: {
                    50: '#f3f8f3',
                    100: '#e3efe4',
                    200: '#c5dcc8',
                    400: '#4f9a58',
                    500: '#2f7d3a',
                    600: '#246b32',
                    700: '#1b5428',
                    800: '#143f20',
                    900: '#0d2c16',
                    950: '#071810',
                },
                soil: {
                    400: '#c4a574',
                    500: '#a8844f',
                },
            },
            boxShadow: {
                card: '0 5px 22px rgba(26, 61, 37, 0.07)',
                sidebar: '8px 0 28px rgba(7, 39, 22, 0.14)',
            },
            maxWidth: {
                shell: '72rem',
            },
        },
    },

    plugins: [forms],
};
