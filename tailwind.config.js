import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/Enums/**/*.php',
        './app/Models/**/*.php',
    ],

    theme: {
        extend: {
            colors: {
                brand: {
                    primary: '#002366',
                    'primary-dark': '#001948',
                    accent: '#1c50a7',
                    'accent-light': '#6B9BF0',
                    secondary: '#285a34',
                    'secondary-dark': '#1e4628',
                    beige: '#F2EFE9',
                    ivory: '#F4F1EA',
                    offwhite: '#FAFAFA',
                    muted: '#4B5B73',
                    'muted-dark': '#B9C3D3',
                    subtle: '#8E9CB4',
                    night: '#070E1A',
                    dark: '#050A14',
                },
            },
            fontFamily: {
                sans: ['Manrope', 'Inter', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', 'Georgia', ...defaultTheme.fontFamily.serif],
            },
        },
    },

    plugins: [forms],
};
