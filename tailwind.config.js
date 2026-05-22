import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                rose: {
                    25: '#fff8f8',
                    50: '#fff1f2',
                    100: '#ffe4e6',
                    200: '#fecdd3',
                    300: '#fda4af',
                    400: '#fb7185',
                    500: '#f43f5e',
                    600: '#e11d48',
                    700: '#be123c',
                    800: '#9f1239',
                    900: '#881337',
                },
                pink: {
                    25: '#fef9fb',
                    50: '#fdf2f8',
                    100: '#fce7f3',
                    200: '#fbcfe8',
                    300: '#f9a8d4',
                    400: '#f472b6',
                    500: '#ec4899',
                    600: '#db2777',
                    700: '#be185d',
                    800: '#9d174d',
                    900: '#831843',
                },
                blush: {
                    50: '#fef5f7',
                    100: '#fde8ee',
                    200: '#fbc8d8',
                    300: '#f8a0bc',
                    400: '#f56fa0',
                    500: '#ef4585',
                    600: '#de2268',
                },
                lavender: {
                    50: '#f8f4ff',
                    100: '#f0e8ff',
                    200: '#e0d0ff',
                    300: '#c8a8ff',
                    400: '#b080ff',
                    500: '#9855f5',
                },
                cream: {
                    50: '#fffdf9',
                    100: '#fff9f0',
                    200: '#fff3e0',
                    300: '#ffe4b5',
                },
            },
            fontFamily: {
                'display': ['"Playfair Display"', 'serif'],
                'body': ['"DM Sans"', 'sans-serif'],
                'accent': ['"Dancing Script"', 'cursive'],
                sans: ['"DM Sans"', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                '2xl': '1rem',
                '3xl': '1.5rem',
                '4xl': '2rem',
            },
            boxShadow: {
                'soft': '0 2px 20px 0 rgba(244, 114, 182, 0.1)',
                'pink': '0 4px 30px 0 rgba(244, 114, 182, 0.2)',
                'pink-lg': '0 8px 40px 0 rgba(244, 114, 182, 0.25)',
                'card': '0 1px 15px 0 rgba(0,0,0,0.06)',
            },
            animation: {
                'float': 'float 3s ease-in-out infinite',
                'pulse-soft': 'pulse-soft 2s ease-in-out infinite',
                'slide-in': 'slideIn 0.3s ease-out',
                'fade-in': 'fadeIn 0.5s ease-out',
                'bounce-soft': 'bounceSoft 1s ease-in-out',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-8px)' },
                },
                'pulse-soft': {
                    '0%, 100%': { opacity: '1' },
                    '50%': { opacity: '0.7' },
                },
                slideIn: {
                    '0%': { transform: 'translateY(-10px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                bounceSoft: {
                    '0%, 100%': { transform: 'scale(1)' },
                    '50%': { transform: 'scale(1.05)' },
                },
            },
            backgroundImage: {
                'gradient-pink': 'linear-gradient(135deg, #fce7f3 0%, #ffe4e6 50%, #fef3c7 100%)',
                'gradient-rose': 'linear-gradient(135deg, #fb7185 0%, #f472b6 100%)',
                'gradient-soft': 'linear-gradient(135deg, #fdf2f8 0%, #fff1f2 100%)',
            },
        },
    },
    plugins: [forms],
};