(() => {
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
})();
