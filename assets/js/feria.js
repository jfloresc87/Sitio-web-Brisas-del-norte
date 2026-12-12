(() => {
  const themeToggle = document.querySelector('#themeToggle');
  const syncThemeControl = () => {
    const dark = document.documentElement.dataset.theme === 'dark';
    themeToggle.setAttribute('aria-label', dark ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro');
    themeToggle.setAttribute('title', dark ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro');
    themeToggle.setAttribute('aria-pressed', String(dark));
  };
  syncThemeControl();
  themeToggle.addEventListener('click', () => {
    const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    document.documentElement.dataset.theme = next;
    syncThemeControl();
    try {
      localStorage.setItem('brisas-theme', next);
    } catch (error) {
      console.warn('No se pudo guardar la preferencia de tema.', error);
    }
  });

  const formModal = document.querySelector('#fairFormModal');
  bootstrap.Modal.getOrCreateInstance(formModal).show();
})();
