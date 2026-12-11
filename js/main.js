document.addEventListener('DOMContentLoaded', () => {
  const data = document.getElementById('archive-data');
  if (!data) return;
  const items = JSON.parse(data.textContent);
  const list = document.querySelector('.collection-ul');
  const showStoryPreview = list.classList.contains('home-collection');
  const filterPills = document.querySelector('.filter-pills');
  const shuffleButton = document.querySelector('.collection-shuffle');
  const shuffleControl = shuffleButton.closest('.collection-shuffle-control');
  const shuffleStatus = document.querySelector('.collection-shuffle-status');
  const search = document.getElementById('collection-search');
  const min = document.getElementById('dur-slider-min');
  const max = document.getElementById('dur-slider-max');
  const filters = document.querySelector('.collection-filters');
  const desktop = window.matchMedia('(min-width: 992px)');
  filters.open = desktop.matches;
  desktop.addEventListener('change', event => { filters.open = event.matches; });
  const filterCount = document.querySelector('.active-filter-count');
  const categories = [...document.querySelectorAll('.category:not(.languages) input')];
  const languages = [...document.querySelectorAll('.languages input')];
  let durationActive = false;
  const element = (tag, className, text) => {
    const el = document.createElement(tag);
    el.className = className;
    if (text != null) el.textContent = text;
    return el;
  };
  function renderFilterPills(activeFilters) {
    filterPills.replaceChildren();
    filterPills.hidden = activeFilters.length === 0;
    activeFilters.forEach(({checkbox, type}, index) => {
      const item = document.createElement('li');
      const button = element('button', 'filter-pill');
      button.type = 'button';
      button.setAttribute('aria-label', `Remove ${checkbox.value} ${type} filter`);
      const icon = element('span', 'filter-pill-remove', '×');
      icon.setAttribute('aria-hidden', 'true');
      button.append(element('span', 'filter-pill-label', checkbox.value), icon);
      button.addEventListener('click', () => {
        const restoreFocus = document.activeElement === button;
        checkbox.checked = false;
        render();
        if (restoreFocus) {
          const remaining = filterPills.querySelectorAll('button');
          (remaining[index] ?? remaining[index - 1] ?? search).focus({preventScroll: true});
        }
      });
      item.append(button);
      filterPills.append(item);
    });
  }
  function render() {
    const activeCategories = categories.filter(checkbox => checkbox.checked);
    const activeLanguages = languages.filter(checkbox => checkbox.checked);
    const cats = activeCategories.map(checkbox => checkbox.value);
    const langs = activeLanguages.map(checkbox => checkbox.value);
    const query = search.value.trim().toLocaleLowerCase();
    const filtered = items.filter(item =>
      [item.title, item.description, ...item.subjects].join(' ').toLocaleLowerCase().includes(query) &&
      (!cats.length || item.categories.some(c => cats.includes(c))) &&
      (!langs.length || item.languages.some(l => langs.includes(l))) &&
      (!durationActive || (item.duration !== null && item.duration >= Number(min.value) && item.duration <= Number(max.value)))
    );
    list.replaceChildren();
    for (const item of filtered) {
      const li = element('li', item.image ? 'collections-item' : 'collections-item no-image');
      const link = element('a', 'collection-card');
      link.href = item.url;
      if (item.image) {
        const img = element('img', 'item-img');
        img.src = item.image; img.alt = ''; img.loading = 'lazy';
        img.addEventListener('error', () => {
          li.classList.add('no-image');
          img.replaceWith(element('div', 'item-img media-placeholder', 'No image available'));
        }, {once: true});
        link.append(img);
      } else link.append(element('div', 'item-img media-placeholder', 'No image available'));
      const heading = element('h3', 'item-title fs-md', item.title);
      heading.id = `collection-story-${list.childElementCount}`;
      link.setAttribute('aria-labelledby', heading.id);
      const caption = element('div', 'item-caption');
      caption.append(heading);
      if (showStoryPreview && item.date) {
        const date = element('p', 'item-date fs-xs', item.date);
        date.id = `${heading.id}-date`;
        link.setAttribute('aria-describedby', date.id);
        caption.append(date);
      }
      const detailContent = showStoryPreview ? element('div', 'item-preview-content') : caption;
      if (item.collection) detailContent.append(element('p', 'item-short-title fs-xs', item.collection));
      if (item.description) detailContent.append(element('p', 'item-description fs-body', item.description));
      if (item.languages.length) detailContent.append(element('p', 'item-language fs-xs', item.languages.join(', ')));
      const details = [];
      if (item.date && !showStoryPreview) details.push(item.date);
      if (item.duration !== null) details.push(`${Math.round(item.duration * 10) / 10} min`);
      if (details.length) detailContent.append(element('p', 'item-meta fs-xs', details.join(' · ')));
      if (showStoryPreview && detailContent.childElementCount) {
        const preview = element('div', 'item-preview');
        preview.append(detailContent);
        caption.append(preview);
      }
      link.append(caption);
      li.append(link);
      list.append(li);
    }
    if (!filtered.length) {
      const message = items.length ? 'No stories match your search or filters.' : 'No stories are available yet.';
      list.append(element('li', 'collection-empty', message));
    }
    const count = filtered.length === items.length ? items.length : `${filtered.length} of ${items.length}`;
    document.getElementById('collection-count').textContent = `${count} ${items.length === 1 ? 'story' : 'stories'}`;
    shuffleButton.disabled = filtered.length < 2;
    shuffleStatus.textContent = '';
    const activeFilters = cats.length + langs.length + Number(durationActive);
    filterCount.textContent = activeFilters ? `(${activeFilters})` : '';
    filterCount.hidden = !activeFilters;
    renderFilterPills([
      ...activeCategories.map(checkbox => ({checkbox, type: 'category'})),
      ...activeLanguages.map(checkbox => ({checkbox, type: 'native language'})),
    ]);
    updateSlider();
  }
  function updateSlider() {
    for (const [slider, cls] of [[min, 'min'], [max, 'max']]) {
      const label = document.querySelector(`.dur-slider-label.${cls}`);
      label.textContent = `${slider.value} min`;
    }
    const a = Number(min.value) / Number(min.max) * 100, b = Number(max.value) / Number(max.max) * 100;
    min.classList.toggle('at-start', b === 0);
    document.querySelector('.slider-track').style.background = `linear-gradient(to right, #D5D8E5 ${a}%, #360078 ${a}%, #360078 ${b}%, #D5D8E5 ${b}%)`;
  }
  function clearDuration() { min.value = 0; max.value = max.max; durationActive = false; }
  function clearChecks(checks) { checks.forEach(c => { c.checked = false; }); }
  function reset() { search.value = ''; clearChecks([...categories, ...languages]); clearDuration(); render(); }
  min.addEventListener('input', () => { min.value = Math.min(Number(min.value), Number(max.value)); durationActive = true; render(); });
  max.addEventListener('input', () => { max.value = Math.max(Number(max.value), Number(min.value)); durationActive = true; render(); });
  [...categories, ...languages].forEach(c => c.addEventListener('change', render));
  search.addEventListener('input', render);
  document.getElementById('collection-search-form').addEventListener('submit', e => { e.preventDefault(); render(); });
  document.getElementById('duration-clear').addEventListener('click', () => { clearDuration(); render(); });
  document.getElementById('category-clear')?.addEventListener('click', () => { clearChecks(categories); render(); });
  document.getElementById('language-clear')?.addEventListener('click', () => { clearChecks(languages); render(); });
  document.querySelector('.clear-all').addEventListener('click', reset);
  shuffleControl.addEventListener('pointerenter', () => shuffleControl.classList.remove('tooltip-dismissed'));
  shuffleButton.addEventListener('focus', () => shuffleControl.classList.remove('tooltip-dismissed'));
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && (shuffleControl.matches(':hover') || shuffleButton.matches(':focus-visible'))) {
      shuffleControl.classList.add('tooltip-dismissed');
    }
  });
  shuffleButton.addEventListener('click', () => {
    const cards = [...list.children];
    if (cards.length < 2) return;
    for (let index = cards.length - 1; index > 0; index--) {
      const swapIndex = Math.floor(Math.random() * (index + 1));
      [cards[index], cards[swapIndex]] = [cards[swapIndex], cards[index]];
    }
    if (cards.every((card, index) => card === list.children[index])) {
      const swapIndex = 1 + Math.floor(Math.random() * (cards.length - 1));
      [cards[0], cards[swapIndex]] = [cards[swapIndex], cards[0]];
    }
    list.append(...cards);
    shuffleStatus.textContent = 'Stories shuffled.';
  });
  const viewButtons = [...document.querySelectorAll('.view-select button')];
  for (const button of viewButtons) {
    button.addEventListener('click', () => {
      for (const control of viewButtons) {
        const active = control === button;
        control.setAttribute('aria-pressed', String(active));
        list.classList.toggle(control.id, active);
      }
    });
  }
  render();
});
