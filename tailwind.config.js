/** @type {import('tailwindcss').Config} */
export default {
  content: ["./resources/views/**/*.blade.php", "./resources/js/**/*.js"],
  theme: {
    extend: {
      colors: { brand: { DEFAULT: "#ca8a04", dark: "#a16207" } },
    },
  },
  plugins: [],
}
