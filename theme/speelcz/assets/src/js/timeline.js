// Timeline: the description of a milestone opens on click (hover and focus are handled in CSS).
// Only one milestone is open at a time; a click outside closes it.
document.querySelectorAll('.wp-block-speelcz-timeline').forEach((timeline) => {
  const items = timeline.querySelectorAll('.speel-timeline__item');

  const setOpen = (item, open) => {
    item.classList.toggle('is-open', open);
    item.querySelector('button.speel-timeline__year')?.setAttribute('aria-expanded', String(open));
  };
  const closeAll = (except) => items.forEach((item) => {
    if (item !== except) {
      setOpen(item, false);
    }
  });

  items.forEach((item) => {
    item.querySelector('button.speel-timeline__year')?.addEventListener('click', () => {
      const open = !item.classList.contains('is-open');
      closeAll(item);
      setOpen(item, open);
    });
  });

  document.addEventListener('click', (event) => {
    if (!timeline.contains(event.target)) {
      closeAll(null);
    }
  });
  timeline.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeAll(null);
    }
  });
});
