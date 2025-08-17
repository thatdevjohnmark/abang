/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./app/**/*.php",
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#e6f3ff',
          100: '#b3d9ff',
          200: '#80bfff',
          300: '#4da6ff',
          400: '#1a8cff',
          500: '#0072AE', // Main brand blue
          600: '#005c8a',
          700: '#004666',
          800: '#003042',
          900: '#001a1e',
        },
        secondary: {
          50: '#fdf2f0',
          100: '#f8d5ce',
          200: '#f3b8ac',
          300: '#ee9b8a',
          400: '#e97d68',
          500: '#D05842', // Main brand orange-red
          600: '#a64635',
          700: '#7d3428',
          800: '#53221a',
          900: '#2a110d',
        },
        golden: '#EFBF27',
        red: '#E51B1F',
        neutral: '#F5F5F5',
        charcoal: '#1A1A1A',
        cyan: '#4CC4E3',
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
      },
    },
  },
  plugins: [],
}
