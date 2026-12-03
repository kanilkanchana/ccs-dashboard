/* CCS R99 - Facebook-native controls, one portrait player at a time. */
(() => {
  'use strict';
  const root = document.getElementById('ccs-r99-reels');
  if (!root || root.dataset.initialized === '1') return;
  const tabs = [...root.querySelectorAll('.r99-tab')];
  const panels = [...root.querySelectorAll('.r99-panel')];
  if (tabs.length !== 3 || panels.length !== 3) return;
  const allowed = ['2347343722336136','953994443804207','1699164144923507'];
  if (panels.some((panel, i) => panel.dataset.reelId !== allowed[i])) return;
  root.dataset.initialized = '1';
  root.classList.add('r99-js');
  root.querySelector('.r99-tabs').setAttribute('role','tablist');
  let active = 0, frame = null, previousWidth = 0, resizeTimer = null;
  const makeFrame = (panel, force = false) => {
    const slot = panel.querySelector('.r99-portrait');
    if (!slot) return;
    const width = Math.floor(slot.getBoundingClientRect().width);
    // Facebook's embedded player has a minimum supported width of 220px.
    // At smaller widths leave the direct Facebook link available instead.
    if (width < 220) {
      if (frame) frame.remove();
      frame = null; previousWidth = 0;
      return;
    }
    if (frame && frame.parentElement === slot && !force && Math.abs(previousWidth - width) < 8) return;
    if (frame) frame.remove();
    previousWidth = width;
    const href = `https://www.facebook.com/reel/${panel.dataset.reelId}/`;
    const src = new URL('https://www.facebook.com/plugins/video.php');
    src.searchParams.set('href', href);
    src.searchParams.set('show_text', 'false');
    src.searchParams.set('width', String(width));
    src.searchParams.set('height', String(Math.round(width * 16 / 9)));
    frame = document.createElement('iframe');
    frame.title = panel.querySelector('.r99-title').textContent.trim() + ' | Facebook Reel';
    frame.width = String(width);
    frame.height = String(Math.round(width * 16 / 9));
    frame.loading = 'lazy';
    frame.referrerPolicy = 'strict-origin-when-cross-origin';
    frame.allow = 'autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share; fullscreen';
    frame.allowFullscreen = true;
    frame.src = src.href;
    slot.append(frame);
  };
  const select = (index, focus = false) => {
    const next = (index + tabs.length) % tabs.length;
    const changed = next !== active;
    active = next;
    if (changed && frame) { frame.remove(); frame = null; previousWidth = 0; }
    tabs.forEach((tab,i) => {
      const current = i === active;
      tab.classList.toggle('is-active', current);
      tab.setAttribute('role','tab');
      tab.setAttribute('aria-selected', String(current));
      tab.setAttribute('aria-controls', panels[i].id);
      tab.tabIndex = current ? 0 : -1;
      panels[i].hidden = !current;
      panels[i].setAttribute('role','tabpanel');
      panels[i].setAttribute('aria-labelledby', tab.id);
    });
    makeFrame(panels[active]);
    if (focus) tabs[active].focus();
  };
  tabs.forEach((tab,i) => {
    tab.addEventListener('click', e => {
      if (e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
      e.preventDefault(); select(i);
    });
    tab.addEventListener('keydown', e => {
      if (!['ArrowLeft','ArrowRight','Home','End',' '].includes(e.key)) return;
      e.preventDefault();
      select(e.key === 'Home' ? 0 : e.key === 'End' ? tabs.length - 1 : e.key === 'ArrowLeft' ? i - 1 : e.key === 'ArrowRight' ? i + 1 : i, true);
    });
  });
  panels.forEach(panel => {
    panel.querySelector('[data-r99-prev]').addEventListener('click', () => select(active-1, true));
    panel.querySelector('[data-r99-next]').addEventListener('click', () => select(active+1, true));
    panel.querySelector('[data-r99-reload]').addEventListener('click', () => makeFrame(panels[active], true));
  });
  const resize = () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => makeFrame(panels[active]), 260);
  };
  if ('ResizeObserver' in window) {
    const observer = new ResizeObserver(resize);
    panels.forEach(panel => observer.observe(panel.querySelector('.r99-portrait')));
  } else window.addEventListener('resize',resize);
  select(0);
})();
