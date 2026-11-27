/** @type {import('browser-sync').Options} */
module.exports = {
  proxy: {
    target: 'https://speelcz.local',
    secure: false,
  },
  port: 3000,
  open: true,
  notify: false,
  ghostMode: false,
  files: [
    'theme/**/*.php',
    'theme/speelcz/assets/dist/**/*.{css,js}',
  ],
};
