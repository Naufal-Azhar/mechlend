/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './app/**/*.php',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
        mono: ['JetBrains Mono', 'monospace'],
      },
      backgroundImage: {
        // ponytail: blueprint grid via utility, value reused for guest layout
        'grid-blueprint': "linear-gradient(to right, rgba(51,65,85,0.4) 1px, transparent 1px), linear-gradient(to bottom, rgba(51,65,85,0.4) 1px, transparent 1px)",
      },
    },
  },
  plugins: [],
}

