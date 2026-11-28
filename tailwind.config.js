/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './theme/speelcz/**/*.php',
    './theme/speelcz/assets/src/**/*.{js,jsx}',
  ],
  // The preflight reset would override theme typography and the block editor.
  corePlugins: {
    preflight: false,
  },
  theme: {
    extend: {},
  },
  plugins: [],
};
