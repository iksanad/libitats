/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          dark:      '#563232',
          DEFAULT:   '#84240c',
          accent:    '#da6d42',
          highlight: '#fec18b',
          bg:        '#e7cfb3',
          neutral:   '#f1f1f1',
        }
      },
      fontFamily: {
        sans: ['Poppins', 'sans-serif'],
      }
    },
  },
  plugins: [],
}
