// Débora Seixas — Versão 2
(() => {
  const photos = Array.from(document.querySelectorAll('.partnership-photo'));
  const toggle = document.querySelector('.slides-toggle');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const intervalMs = 4500;
  const year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();
  if (!toggle || photos.length < 2) return;

  let paused = motion.matches;
  let current = 0;
  let timer;
  function update() {
    clearInterval(timer);
    toggle.textContent = paused ? 'Reproduzir fotos' : 'Pausar fotos';
    if (paused || document.hidden) return;
    timer = setInterval(() => {
      photos[current].hidden = true;
      current = (current + 1) % photos.length;
      photos[current].hidden = false;
    }, intervalMs);
  }
  toggle.hidden = false;
  toggle.addEventListener('click', () => {
    paused = !paused;
    update();
  });
  motion.addEventListener('change', () => {
    if (motion.matches) paused = true;
    update();
  });
  document.addEventListener('visibilitychange', update);
  update();
})();
