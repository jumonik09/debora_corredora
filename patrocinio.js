const photos = [...document.querySelectorAll('.partnership-photo')];
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

let currentPhoto = 0;
let timer;

function showNextPhoto() {
  photos[currentPhoto].hidden = true;
  currentPhoto = (currentPhoto + 1) % photos.length;
  photos[currentPhoto].hidden = false;
}

function updateSlideshow() {
  window.clearInterval(timer);
  if (!reducedMotion.matches && !document.hidden) {
    timer = window.setInterval(showNextPhoto, 4500);
  }
}

reducedMotion.addEventListener('change', updateSlideshow);

document.addEventListener('visibilitychange', updateSlideshow);
updateSlideshow();
