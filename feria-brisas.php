<?php
require __DIR__.'/includes/bootstrap.php';
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Feria Brisas | <?= e($JUNTA['nombre']) ?></title>
<meta name="description" content="Formulario de inscripción e información de la Feria Brisas del Norte.">
<link rel="icon" href="/<?= e($JUNTA['logo']) ?>">
<script>
  (() => {
    let theme = 'light';
    try {
      const saved = localStorage.getItem('brisas-theme');
      if (saved === 'light' || saved === 'dark') theme = saved;
    } catch (error) {
      console.warn('No se pudo leer la preferencia de tema guardada.', error);
    }
    document.documentElement.dataset.theme = theme;
  })();
</script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="/assets/css/style.css?v=<?= filemtime(__DIR__.'/assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="fair-page">
<nav class="fair-nav" aria-label="Navegación de la feria">
  <a class="fair-brand" href="/" aria-label="Volver al inicio">
    <img src="/<?= e($JUNTA['logo']) ?>" alt="" width="44" height="44">
    <span>Brisas del Norte <small>UV N° 8 · Conchalí</small></span>
  </a>
  <button class="theme-toggle" id="themeToggle" type="button" aria-label="Cambiar a modo oscuro" title="Cambiar tema" aria-pressed="false">
    <span class="theme-icon theme-icon-sun" aria-hidden="true">☀</span>
    <span class="theme-icon theme-icon-moon" aria-hidden="true">☾</span>
  </button>
</nav>
<main class="fair-main">
  <section class="fair-card" aria-labelledby="fairTitle">
    <span class="fair-kicker">Comunidad · Encuentro · Emprendimiento</span>
    <div class="fair-mark" aria-hidden="true">✦</div>
    <h1 id="fairTitle">Feria Brisas</h1>
    <p>Un espacio para encontrarnos, compartir y celebrar el talento de nuestra comunidad.</p>
    <button class="btn btn-sun btn-lg" type="button" data-bs-toggle="modal" data-bs-target="#fairFormModal">
      Abrir formulario <span aria-hidden="true">↗</span>
    </button>
    <a class="fair-back" href="/">Volver al sitio de Brisas del Norte</a>
  </section>
</main>
<div class="modal fade fair-modal" id="fairFormModal" tabindex="-1" aria-labelledby="fairModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <span class="section-kicker">Feria Brisas</span>
          <h2 class="h4 mt-1 mb-0" id="fairModalTitle">Formulario de la feria</h2>
        </div>
        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Cerrar formulario"></button>
      </div>
      <div class="modal-body">
        <iframe
          class="fair-form-frame"
          src="https://docs.google.com/forms/d/e/1FAIpQLSf-M9h-aW6g9M6IFbA2KBab5eiJQgQygN4xMO42WGGx_K0xZA/viewform?usp=send_form"
          title="Formulario de la Feria Brisas"
          loading="eager"
          allowfullscreen>
          Cargando formulario…
        </iframe>
      </div>
      <div class="modal-footer justify-content-between">
        <span class="small text-muted">¿No se muestra correctamente?</span>
        <a class="btn btn-outline-sea" href="https://forms.gle/QC2ng7tdB9KRXCX17" target="_blank" rel="noopener noreferrer">Abrir en Google Forms ↗</a>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/feria.js?v=<?= filemtime(__DIR__.'/assets/js/feria.js') ?>"></script>
</body>
</html>
