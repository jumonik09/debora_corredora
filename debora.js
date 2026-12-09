document.documentElement.classList.add('js-ready');

const siteOpening = document.querySelector('.site-opening');
if (siteOpening && typeof siteOpening.showModal === 'function' && !location.hash
    && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const skipOpening = siteOpening.querySelector('.site-opening-skip');
  skipOpening.addEventListener('click', () => siteOpening.close());
  siteOpening.showModal();
  const openingTimer = window.setTimeout(() => siteOpening.close(), 5200);

  siteOpening.addEventListener('close', () => {
    window.clearTimeout(openingTimer);
    document.querySelector('#conteudo').focus({ preventScroll: true });
  }, { once: true });
}

const menuButton = document.querySelector('.menu-toggle');
const navigation = document.querySelector('#navigation');
function setMenuExpanded(expanded) {
  menuButton.setAttribute('aria-expanded', String(expanded));
  navigation.classList.toggle('open', expanded);
}
menuButton.addEventListener('click', () => {
  setMenuExpanded(menuButton.getAttribute('aria-expanded') !== 'true');
});
navigation.addEventListener('click', event => {
  if (event.target.closest('a')) setMenuExpanded(false);
});
menuButton.closest('header').addEventListener('keydown', event => {
  if (event.key === 'Escape' && menuButton.getAttribute('aria-expanded') === 'true') {
    setMenuExpanded(false);
    menuButton.focus();
  }
});
const contactDialog = document.getElementById('contact-dialog');
const ticketBrand = document.querySelector('.ticket-brand');
ticketBrand?.addEventListener('click', () => {
  const isExpanded = ticketBrand.getAttribute('aria-pressed') === 'true';
  ticketBrand.setAttribute('aria-pressed', String(!isExpanded));
});

document.getElementById('contact-open').addEventListener('click', () => contactDialog.showModal());
contactDialog.querySelector('.close-dialog').addEventListener('click', () => contactDialog.close());
contactDialog.addEventListener('click', event => {
  if (event.target !== contactDialog) return;
  const bounds = contactDialog.getBoundingClientRect();
  if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) {
    contactDialog.close();
  }
});
if ('IntersectionObserver' in window) {
  const observer = new IntersectionObserver(entries => entries.forEach(entry => {
    if (entry.isIntersecting) { entry.target.classList.add('visible'); observer.unobserve(entry.target); }
  }), { threshold: 0.08 });
  document.querySelectorAll('.reveal').forEach(section => observer.observe(section));
} else document.querySelectorAll('.reveal').forEach(section => section.classList.add('visible'));
if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
  document.querySelectorAll('.journey-video').forEach(video => {
    const observer = new IntersectionObserver(([entry]) => {
      if (entry.intersectionRatio < 0.25) return;
      observer.disconnect();
      video.muted = true;
      video.play().catch(() => {
        // The native controls remain available if the browser blocks playback.
      });
    }, { threshold: 0.25 });
    video.addEventListener('play', () => observer.disconnect(), { once: true });
    observer.observe(video);
  });
}

const journeyGallery = document.getElementById('journey-video-gallery');
const journeyControls = document.querySelector('.journey-reel-controls');
if (journeyGallery && journeyControls) {
  const [previousVideo, nextVideo] = journeyControls.querySelectorAll('button');
  const updateJourneyControls = () => {
    const maxScroll = journeyGallery.scrollWidth - journeyGallery.clientWidth;
    journeyControls.hidden = maxScroll <= 1;
    previousVideo.disabled = journeyGallery.scrollLeft <= 1;
    nextVideo.disabled = journeyGallery.scrollLeft >= maxScroll - 1;
  };

  const scrollJourney = direction => {
    const [firstVideo, secondVideo] = journeyGallery.querySelectorAll('video');
    journeyGallery.scrollBy({
      left: direction * (secondVideo.offsetLeft - firstVideo.offsetLeft),
      behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
    });
  };

  previousVideo.addEventListener('click', () => scrollJourney(-1));
  nextVideo.addEventListener('click', () => scrollJourney(1));
  journeyGallery.addEventListener('scroll', updateJourneyControls, { passive: true });
  window.addEventListener('resize', updateJourneyControls);
  updateJourneyControls();
}

document.getElementById('year').textContent = new Date().getFullYear();

const finishPhoto = document.querySelector('.hero-finish');
const finishMotion = window.matchMedia('(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)');

if (finishPhoto) {
  const hero = finishPhoto.closest('.hero');
  const resetFinishOffset = () => finishPhoto.style.removeProperty('--finish-offset');

  hero.addEventListener('pointermove', event => {
    if (!finishMotion.matches || event.pointerType !== 'mouse') return;

    const bounds = hero.getBoundingClientRect();
    const position = (event.clientX - bounds.left) / bounds.width - 0.5;
    finishPhoto.style.setProperty('--finish-offset', `${(position * 6).toFixed(2)}px`);
  });
  hero.addEventListener('pointerleave', resetFinishOffset);
}

const aboutVideo = document.querySelector('.about-video');

if (aboutVideo && 'IntersectionObserver' in window) {
  const videoObserver = new IntersectionObserver(([entry]) => {
    if (entry.intersectionRatio < 0.6) {
      aboutVideo.pause();
      return;
    }

    aboutVideo.play().catch(() => {
      // The native Play control remains available if the browser blocks autoplay.
    });
  }, { threshold: 0.6 });

  videoObserver.observe(aboutVideo);
}

const aboutVideoPlay = document.querySelector('.about-video-play');

if (aboutVideo && aboutVideoPlay) {
  aboutVideoPlay.hidden = false;
  aboutVideoPlay.addEventListener('click', () => {
    aboutVideo.muted = false;
    aboutVideo.play().catch(() => {
      aboutVideo.focus();
    });
  });
}
