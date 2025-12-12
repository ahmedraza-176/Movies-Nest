/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./assets/**/*.{js,html}",
  ],
  theme: {
    extend: {
      colors: {
        primary: '#FF6B35',      // Orange-red
        secondary: '#004E89',    // Dark blue
        accent: '#F77F00',       // Orange
        dark: '#1B1B2F',         // Dark background
        light: '#F5F5F5',        // Light background
      },
    },
  },
  plugins: [],
}
