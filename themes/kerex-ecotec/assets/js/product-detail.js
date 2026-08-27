(() => {
  const gallery = document.querySelector('.product-gallery');
  const stage = gallery?.querySelector('[data-gallery-stage]');

  gallery?.querySelectorAll('[data-gallery-select]').forEach((control) => {
    control.addEventListener('click', () => {
      const source = control.dataset.src;
      if (!source || !stage) return;

      gallery.querySelectorAll('[data-gallery-select]').forEach((item) => item.classList.remove('is-active'));
      control.classList.add('is-active');
      stage.replaceChildren();

      if (control.dataset.type === 'video') {
        const frame = document.createElement('iframe');
        frame.src = `${source}?autoplay=1`;
        frame.title = control.getAttribute('aria-label') || '';
        frame.allow = 'autoplay; encrypted-media; picture-in-picture';
        frame.allowFullscreen = true;
        stage.append(frame);
      } else {
        const image = document.createElement('img');
        image.src = source;
        image.alt = control.getAttribute('aria-label') || '';
        stage.append(image);
      }
    });
  });

  const unitControls = document.querySelectorAll('[data-unit]');
  unitControls.forEach((control) => {
    control.addEventListener('click', () => {
      const selectedUnit = control.dataset.unit;
      unitControls.forEach((item) => {
        const active = item === control;
        item.classList.toggle('is-active', active);
        item.setAttribute('aria-pressed', String(active));
      });
      document.querySelectorAll('[data-spec-unit]').forEach((value) => {
        value.hidden = value.dataset.specUnit !== selectedUnit;
      });
    });
  });
})();
