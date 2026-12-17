/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./app/**/*.php",
  ],
  darkMode: 'class',
  theme: {
    extend: {
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
      },
      colors: {
        primary: '#1f9d6a',
        secondary: '#157a52',
        brand: {
          50: '#f2fbf7',
          100: '#dff5ea',
          700: '#157a52',
          800: '#116244',
          900: '#0f3d33',
        },
      },
    },
  },
  plugins: [],
}
