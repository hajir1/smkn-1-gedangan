import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/*
 * CATATAN: proyek ini memakai Tailwind v4, yang membaca token dari blok @theme
 * di resources/css/app.css (sumber kebenaran untuk warna & ukuran font).
 * File ini hanya dipertahankan agar tooling lama tidak error; nilainya
 * disamakan dengan app.css.
 */
/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './app/Cms/**/*.php',
    ],
    theme: {
        // Hanya 7 ukuran font (px): 12, 14, 16, 18, 22, 28, 42
        fontSize: {
            xs: ['12px', '18px'],
            sm: ['14px', '22px'],
            base: ['16px', '26px'],
            lg: ['18px', '28px'],
            xl: ['22px', '30px'],
            '2xl': ['28px', '36px'],
            '3xl': ['42px', '48px'],
        },
        extend: {
            colors: {
                // Satu warna merek: #0790DA (500)
                brand: {
                    50: '#eef7fc', 100: '#daeef9', 200: '#b5def4', 300: '#88caed', 400: '#4aaee4',
                    500: '#0790da', 600: '#067cbb', 700: '#056599', 800: '#044e76', 900: '#033a57', 950: '#022539',
                },
                paper: '#fafafa',
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                display: ['Fraunces', ...defaultTheme.fontFamily.serif],
            },
        },
    },
    plugins: [forms],
};
