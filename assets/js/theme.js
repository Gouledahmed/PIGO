(function () {
  const body = document.body;
  if (!body || !body.dataset.theme) return;
  const requested = body.dataset.theme;
  const media = window.matchMedia('(prefers-color-scheme: dark)');
  function apply() {
    const dark = requested === 'sombre' || (requested === 'systeme' && media.matches);
    body.classList.toggle('theme-dark', dark);
    body.classList.toggle('theme-light', !dark);
    body.dataset.resolvedTheme = dark ? 'sombre' : 'clair';
  }
  apply();
  if (requested === 'systeme' && media.addEventListener) media.addEventListener('change', apply);
  else if (requested === 'systeme' && media.addListener) media.addListener(apply);
})();
