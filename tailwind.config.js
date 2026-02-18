import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/css/**/*.css',
    ],
    safelist: [
        'dark',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                tosca: {
                    50: '#effefb',
                    100: '#c7fff3',
                    200: '#8fffe7',
                    300: '#4ffbda',
                    400: '#1de4c6',
                    500: '#05c8ad',
                    600: '#00a28e',
                    700: '#058173',
                    800: '#0a665d',
                    900: '#0d544d',
                },
            },
        },
    },

    plugins: [forms],
};
