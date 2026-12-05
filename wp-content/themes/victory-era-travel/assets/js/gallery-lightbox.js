(function () {
  const main = document.querySelector('.gallery-main');
  const thumbs = [...document.querySelectorAll('.gallery-thumbnail')];
  if (!main || !thumbs.length) return;

  const chevron = (d) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' + d + '"/></svg>';
  const LEFT = chevron('m15 6-6 6 6 6');
  const RIGHT = chevron('m9 6 6 6-6 6');

  const box = document.createElement('div');
  box.className = 'lightbox';
  box.hidden = true;
  box.setAttribute('role', 'dialog');
  box.setAttribute('aria-modal', 'true');
  box.setAttribute('aria-label', 'Photo viewer');
  box.innerHTML =
    '<button type="button" class="lightbox-close" aria-label="Close"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12"/></svg></button>' +
    '<button type="button" class="lightbox-arrow lightbox-prev" aria-label="Previous photo">' + LEFT + '</button>' +
    '<img class="lightbox-image" alt="">' +
    '<button type="button" class="lightbox-arrow lightbox-next" aria-label="Next photo">' + RIGHT + '</button>' +
    '<p class="lightbox-count"></p>';
  document.body.appendChild(box);

  const img = box.querySelector('.lightbox-image');
  const count = box.querySelector('.lightbox-count');
  let index = 0;

  function show(i) {
    index = (i + thumbs.length) % thumbs.length;
    img.src = thumbs[index].querySelector('img').src;
    img.alt = main.querySelector('img').alt;
    count.textContent = (index + 1) + ' / ' + thumbs.length;
  }
  function open() {
    show(Math.max(0, thumbs.findIndex((t) => t.classList.contains('is-active'))));
    box.hidden = false;
    document.body.style.overflow = 'hidden';
  }
  function close() {
    box.hidden = true;
    document.body.style.overflow = '';
  }

  main.querySelector('.gallery-image').style.cursor = 'zoom-in';
  const expand = document.createElement('button');
  expand.type = 'button';
  expand.className = 'gallery-expand';
  expand.setAttribute('aria-label', 'View full screen');
  expand.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>';
  main.appendChild(expand);

  const strip = document.querySelector('.gallery-thumbnails');
  if (strip) {
    const wrap = document.createElement('div');
    wrap.className = 'thumbs-wrap';
    strip.parentNode.insertBefore(wrap, strip);
    wrap.appendChild(strip);
    [['prev', LEFT, -1], ['next', RIGHT, 1]].forEach(([name, glyph, dir]) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'thumbs-arrow thumbs-' + name;
      b.setAttribute('aria-label', name === 'prev' ? 'Scroll thumbnails left' : 'Scroll thumbnails right');
      b.innerHTML = glyph;
      b.addEventListener('click', () => strip.scrollBy({ left: dir * strip.clientWidth * 0.75, behavior: 'smooth' }));
      wrap.appendChild(b);
    });
    const update = () => {
      wrap.classList.toggle('can-prev', strip.scrollLeft > 2);
      wrap.classList.toggle('can-next', strip.scrollLeft + strip.clientWidth < strip.scrollWidth - 2);
    };
    strip.addEventListener('scroll', update);
    window.addEventListener('resize', update);
    update();
  }
  main.addEventListener('click', (e) => {
    if (!e.target.closest('.gallery-arrow')) open();
  });
  box.querySelector('.lightbox-close').addEventListener('click', close);
  box.querySelector('.lightbox-prev').addEventListener('click', () => show(index - 1));
  box.querySelector('.lightbox-next').addEventListener('click', () => show(index + 1));
  box.addEventListener('click', (e) => { if (e.target === box) close(); });
  document.addEventListener('keydown', (e) => {
    if (box.hidden) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowLeft') show(index - 1);
    if (e.key === 'ArrowRight') show(index + 1);
  });
})();
