// Mobile menu and submenus. Hover and keyboard focus are handled in CSS.
const header = document.querySelector('.site-header');

if (header) {
  const menuToggle = header.querySelector('.site-header__toggle');
  const submenuToggles = header.querySelectorAll('.site-menu__toggle');

  const setSubmenu = (button, open) => {
    button.setAttribute('aria-expanded', String(open));
    button.parentElement.classList.toggle('is-open', open);
  };
  const setMenu = (open) => {
    menuToggle.setAttribute('aria-expanded', String(open));
    header.classList.toggle('is-open', open);
  };
  const closeSubmenus = (except) => submenuToggles.forEach((button) => {
    if (button !== except) {
      setSubmenu(button, false);
    }
  });

  menuToggle.addEventListener('click', () => setMenu(!header.classList.contains('is-open')));

  submenuToggles.forEach((button) => button.addEventListener('click', () => {
    closeSubmenus(button);
    setSubmenu(button, button.getAttribute('aria-expanded') !== 'true');
  }));

  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
      return;
    }
    closeSubmenus();
    if (header.classList.contains('is-open')) {
      setMenu(false);
      menuToggle.focus();
    }
  });

  document.addEventListener('click', (event) => {
    if (!header.contains(event.target)) {
      closeSubmenus();
      setMenu(false);
    }
  });
}
