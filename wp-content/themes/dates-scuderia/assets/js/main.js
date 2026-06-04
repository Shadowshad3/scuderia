document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.primary-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  document.querySelectorAll('.ds-product-browser').forEach((wrap) => {
    const speciesTabs = wrap.querySelectorAll('.ds-species-tab');
    const speciesPanels = wrap.querySelectorAll('.ds-species-panel');

    speciesTabs.forEach((tab) => tab.addEventListener('click', () => {
      speciesTabs.forEach(t => t.classList.remove('is-active'));
      speciesPanels.forEach(p => p.classList.remove('is-active'));
      tab.classList.add('is-active');

      const panel = wrap.querySelector(`#${tab.dataset.target}`);
      if (panel) {
        panel.classList.add('is-active');
        const firstFilter = panel.querySelector('.ds-filter[data-filter="all"]');
        if (firstFilter) firstFilter.click();
      }
    }));

    wrap.querySelectorAll('.ds-species-panel').forEach((panel) => {
      const filters = panel.querySelectorAll('.ds-filter');
      const items = panel.querySelectorAll('.ds-product-item');

      filters.forEach((filter) => filter.addEventListener('click', () => {
        const selected = filter.dataset.filter;
        filters.forEach(f => f.classList.remove('is-active'));
        filter.classList.add('is-active');

        items.forEach((item) => {
          const classes = (item.dataset.classes || '').split(',');
          const show = selected === 'all' || classes.includes(selected);
          item.classList.toggle('is-hidden', !show);
        });
      }));
    });
  });

  document.querySelectorAll('[data-home-offerings="scuderia"]').forEach((wrap) => {
    const tabs = wrap.querySelectorAll('.home-offering-tab');
    const panels = wrap.querySelectorAll('.home-offering-panel');

    tabs.forEach((tab) => tab.addEventListener('click', () => {
      tabs.forEach((item) => item.classList.remove('is-active'));
      panels.forEach((panel) => panel.classList.remove('is-active'));
      tab.classList.add('is-active');
      const panel = wrap.querySelector(`#${tab.dataset.target}`);
      if (panel) panel.classList.add('is-active');
    }));
  });

});
