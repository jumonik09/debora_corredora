// Débora Seixas — Versão 2
(() => {
  document.documentElement.classList.add('js-ready');

  // Certificado da maratona
  const certificate = document.querySelector('[data-certificate]');
  if (certificate && !certificate.dataset.zoomReady) {
    certificate.dataset.zoomReady = '1';
    const viewer = document.createElement('dialog');
    viewer.setAttribute('aria-label', 'Certificado da Maratona de Belo Horizonte');
    viewer.style.cssText = 'position:fixed;inset:0;margin:auto;width:min(94vw,112vh,1080px);max-width:94vw;max-height:94dvh;padding:0;border:1px solid #ffffff80;border-radius:16px;background:white;box-shadow:0 20px 70px #160d3055;overflow:hidden';
    const bar = document.createElement('div');
    bar.style.cssText = 'display:flex;align-items:center;justify-content:space-between;padding:6px 10px 6px 18px;background:#f8f6fb;color:#533276;font:600 14px/1.4 system-ui;border-bottom:1px solid #eee8f3';
    bar.textContent = 'Certificado de desempenho';
    const close = document.createElement('button');
    close.type = 'button';
    close.setAttribute('aria-label', 'Fechar certificado');
    close.textContent = '×';
    close.style.cssText = 'display:grid;place-items:center;width:40px;height:40px;border:0;border-radius:50%;padding:0;background:#ede7f5;color:#533276;cursor:pointer;font:24px/1 system-ui';
    const pane = document.createElement('div');
    pane.style.cssText = 'overflow:auto;max-height:calc(92dvh - 56px);overscroll-behavior:contain';
    const image = certificate.querySelector('img').cloneNode();
    image.loading = 'eager';
    image.style.cssText = 'display:block;width:100%;max-width:none;height:auto;cursor:zoom-in';
    bar.append(close);
    pane.append(image);
    viewer.append(bar, pane);
    document.body.append(viewer);
    let hover = false;
    let origin;
    let avoidReopen = false;
    function showCertificate(onHover) {
      if (viewer.open) return;
      hover = onHover;
      origin = certificate.getBoundingClientRect();
      image.style.width = '100%';
      image.style.cursor = 'zoom-in';
      viewer.showModal();
      pane.scrollTo(0, 0);
      if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
        viewer.animate([{opacity:0, transform:'scale(.98)'}, {opacity:1, transform:'scale(1)'}], {duration:160});
      }
    }
    function dismiss() {
      avoidReopen = true;
      viewer.close();
      setTimeout(() => { avoidReopen = false; }, 350);
    }
    certificate.addEventListener('pointerenter', e => {
      if (!avoidReopen && e.pointerType === 'mouse' && matchMedia('(hover:hover)').matches) showCertificate(true);
    });
    certificate.addEventListener('click', () => showCertificate(false));
    certificate.closest('li').querySelector('[data-view-certificate]')?.addEventListener('click', () => showCertificate(false));
    viewer.addEventListener('pointermove', e => {
      if (!hover || e.pointerType !== 'mouse') return;
      const inside = box => {
        if (e.clientX > box.right || box.left > e.clientX) return false;
        return e.clientY >= box.top && box.bottom >= e.clientY;
      };
      if (inside(origin) || inside(viewer.getBoundingClientRect())) return;
      dismiss();
    });
    viewer.addEventListener('click', e => { if (e.target === viewer) dismiss(); });
    viewer.addEventListener('cancel', e => { e.preventDefault(); dismiss(); });
    close.addEventListener('click', dismiss);
    image.addEventListener('click', e => {
      const rect = image.getBoundingClientRect();
      const enlarge = image.style.width === '100%';
      image.style.width = enlarge ? 'max(165%, 850px)' : '100%';
      image.style.cursor = enlarge ? 'zoom-out' : 'zoom-in';
      pane.scrollTo((e.clientX - rect.left) / rect.width * image.clientWidth - pane.clientWidth / 2,
                    (e.clientY - rect.top) / rect.height * image.clientHeight - pane.clientHeight / 2);
    });
  }

  const siteOpening = document.querySelector('.site-opening');
  if (
    siteOpening &&
    typeof siteOpening.showModal === 'function' &&
    !location.hash &&
    !window.matchMedia('(prefers-reduced-motion: reduce)').matches
  ) {
    const skipOpening = siteOpening.querySelector('.site-opening-skip');
    skipOpening.addEventListener('click', () => siteOpening.close());
    siteOpening.showModal();
    const openingTimer = window.setTimeout(() => siteOpening.close(), 5200);

    siteOpening.addEventListener(
      'close',
      () => {
        window.clearTimeout(openingTimer);
        document.querySelector('#conteudo').focus({ preventScroll: true });
      },
      { once: true },
    );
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
  navigation.addEventListener('click', (event) => {
    if (event.target.closest('a')) setMenuExpanded(false);
  });
  menuButton.closest('header').addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menuButton.getAttribute('aria-expanded') === 'true') {
      setMenuExpanded(false);
      menuButton.focus();
    }
  });
  document.addEventListener('click', (event) => {
    if (!menuButton.contains(event.target) && !navigation.contains(event.target)) setMenuExpanded(false);
  });
  const contactDialog = document.getElementById('contact-dialog');
  const ticketBrand = document.querySelector('.ticket-brand');
  ticketBrand?.addEventListener('click', () => {
    const isExpanded = ticketBrand.getAttribute('aria-pressed') === 'true';
    ticketBrand.setAttribute('aria-pressed', String(!isExpanded));
  });

  const contactLink = document.getElementById('contact-open');
  if (typeof contactDialog.showModal === 'function') {
    contactLink.setAttribute('aria-haspopup', 'dialog');
    contactLink.addEventListener('click', (event) => {
      if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
      contactDialog.showModal();
      event.preventDefault();
    });
  }
  contactDialog.querySelector('.close-dialog').addEventListener('click', () => contactDialog.close());
  contactDialog.addEventListener('click', (event) => {
    if (event.target !== contactDialog) return;
    const bounds = contactDialog.getBoundingClientRect();
    if (
      event.clientX < bounds.left ||
      event.clientX > bounds.right ||
      event.clientY < bounds.top ||
      event.clientY > bounds.bottom
    ) {
      contactDialog.close();
    }
  });
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
      (entries) =>
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
          }
        }),
      { threshold: 0.08 },
    );
    document.querySelectorAll('.reveal').forEach((section) => observer.observe(section));
  } else document.querySelectorAll('.reveal').forEach((section) => section.classList.add('visible'));
  // Reproduz apenas os vídeos visíveis, preservando pausas manuais.
  const videos = document.querySelectorAll('.journey-video, .about-video');
  const visible = new Set();
  const pausedByUser = new WeakSet();

  function syncPlayback(video) {
    if (document.hidden || !visible.has(video)) {
      video.pause();
      return;
    }
    if (pausedByUser.has(video) || !video.paused) return;
    video.play().catch((error) => {
      if (error.name !== 'NotAllowedError' || video.muted ||
          document.hidden || !visible.has(video) || pausedByUser.has(video)) return;
      video.muted = true;
      video.play().catch(() => { /* Controles nativos disponíveis. */ });
    });
  }

  const playback = window.IntersectionObserver && new IntersectionObserver((entries) => {
    for (const { target: video, intersectionRatio } of entries) {
      if (intersectionRatio >= 0.25) visible.add(video);
      else visible.delete(video);
      syncPlayback(video);
    }
  }, { threshold: 0.25 });

  videos.forEach((video) => {
    video.addEventListener('pause', () => {
      if (visible.has(video) && !document.hidden && video.paused) pausedByUser.add(video);
    });
    video.addEventListener('play', () => pausedByUser.delete(video));
    playback?.observe(video);
  });
  if (playback) document.addEventListener('visibilitychange', () => videos.forEach(syncPlayback));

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

    const scrollJourney = (direction) => {
      const [firstVideo, secondVideo] = journeyGallery.querySelectorAll('video');
      if (!secondVideo) return;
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
  const finishMotion = window.matchMedia(
    '(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)',
  );

  if (finishPhoto) {
    const hero = finishPhoto.closest('.hero');
    const resetFinishOffset = () => finishPhoto.style.removeProperty('--finish-offset');

    hero.addEventListener('pointermove', (event) => {
      if (!finishMotion.matches || event.pointerType !== 'mouse') return;

      const bounds = hero.getBoundingClientRect();
      const position = (event.clientX - bounds.left) / bounds.width - 0.5;
      finishPhoto.style.setProperty('--finish-offset', `${(position * 6).toFixed(2)}px`);
    });
    hero.addEventListener('pointerleave', resetFinishOffset);
  }

  const aboutVideo = document.querySelector('.about-video');

  const aboutVideoPlay = document.querySelector('.about-video-play');

  if (aboutVideo && aboutVideoPlay) {
    const updateSoundButton = () => {
      aboutVideoPlay.hidden = !aboutVideo.muted;
    };
    aboutVideo.addEventListener('volumechange', updateSoundButton);
    updateSoundButton();
    aboutVideoPlay.addEventListener('click', () => {
      aboutVideo.currentTime = 0;
      aboutVideo.muted = false;
      aboutVideo.focus({ preventScroll: true });
      aboutVideo.play().catch(() => {
        aboutVideo.focus();
      });
    });
  }

  // Fallback for touch browsers without CSS scroll-driven animations.
  if (!window.CSS?.supports('animation-timeline: view()') && 'IntersectionObserver' in window) {
    const podiumObserver = new IntersectionObserver(
      (entries) => {
        for (const entry of entries) {
          entry.target.classList.toggle('podium-visible', entry.intersectionRatio >= 0.55);
        }
      },
      { threshold: 0.55 },
    );

    document.querySelectorAll('.timeline-result--gold').forEach((result) => {
      const photo = result.closest('.timeline-entry')?.querySelector('.race-photo');
      if (photo) podiumObserver.observe(photo);
    });
  }
})();
