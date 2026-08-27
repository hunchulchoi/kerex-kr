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

  const dialog = document.querySelector('[data-gallery-dialog]');
  document.querySelector('[data-gallery-expand]')?.addEventListener('click', () => {
    const content = dialog?.querySelector('[data-gallery-dialog-content]');
    const current = stage?.querySelector('img, iframe');
    if (!dialog || !content || !current) return;
    content.replaceChildren(current.cloneNode(true));
    dialog.showModal();
  });
  dialog?.querySelector('[data-gallery-close]')?.addEventListener('click', () => dialog.close());
  dialog?.addEventListener('click', (event) => { if (event.target === dialog) dialog.close(); });

  document.querySelector('[data-expand-specs]')?.addEventListener('click', (event) => {
    const button = event.currentTarget;
    const details = [...document.querySelectorAll('.product-spec-accordion details')];
    const expand = button.getAttribute('aria-expanded') !== 'true';
    details.forEach((item) => { item.open = expand; });
    button.setAttribute('aria-expanded', String(expand));
    button.firstChild.textContent = expand ? '모두 접기 ' : '모두 펼치기 ';
  });

  document.querySelectorAll('[data-hotspot]').forEach((hotspot) => {
    hotspot.addEventListener('click', () => {
      const expanded = hotspot.getAttribute('aria-expanded') === 'true';
      document.querySelectorAll('[data-hotspot]').forEach((item) => item.setAttribute('aria-expanded', 'false'));
      hotspot.setAttribute('aria-expanded', String(!expanded));
    });
  });
})();
