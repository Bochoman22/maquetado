{{-- resources/views/partials/theme-toggle.blade.php --}}
<style>
  :root{
    --bg: #ffffff;
    --fg: #ffffff;      /* color blanco usado en modo oscuro */
    --fg-dark: #111827; /* color oscuro para elementos con fondo blanco */
    --page-bg: #ffffff; /* fondo claro por defecto */
    --page-fg: #111827; /* color texto en modo claro */
  }

  /* MODO OSCURO (variables) */
  html.dark {
    --page-bg: #0b1220;
    --page-fg: #e6eef8;
    --fg: #ffffff;
    --fg-dark: #111827;
  }

  /* BODY: fondo general (lo puedes mantener u omitir si tu layout lo maneja) */
  body{
    background: var(--page-bg);
    color: var(--page-fg);
    transition: background .25s ease, color .25s ease;
  }

  /* -----------------------
     REGLA FUERTE: texto BLANCO en modo oscuro
     Aplicada a la mayoría de elementos. (lista extensa para mayor alcance)
     ----------------------- */
  html.dark body,
  html.dark body p,
  html.dark body span,
  html.dark body a,
  html.dark body h1,
  html.dark body h2,
  html.dark body h3,
  html.dark body h4,
  html.dark body h5,
  html.dark body h6,
  html.dark body li,
  html.dark body ul,
  html.dark body ol,
  html.dark body strong,
  html.dark body em,
  html.dark body small,
  html.dark body label,
  html.dark body .text,
  html.dark body .title,
  html.dark body .subtitle,
  html.dark body .card-title,
  html.dark body .card-text,
  html.dark body .table thead th,
  html.dark body .table tbody td {
    color: var(--fg) !important;
  }

  /* -----------------------
     EXCEPCIONES (deben ir DESPUÉS para sobrescribir)
     Mantener texto OSCURO cuando el elemento TIENE fondo BLANCO.
     ----------------------- */

  /* Inputs, textarea, selects y sus placeholders -> texto oscuro */
  html.dark input,
  html.dark input * ,
  html.dark textarea,
  html.dark textarea * ,
  html.dark select,
  html.dark select * {
    color: var(--fg-dark) !important;
  }

  html.dark input::placeholder,
  html.dark textarea::placeholder {
    color: rgba(0,0,0,0.65) !important;
  }

  /* Clases comunes (bootstrap / plantillas) */
  html.dark .form-control,
  html.dark .form-control * ,
  html.dark .input-group,
  html.dark .input-group * {
    color: var(--fg-dark) !important;
  }

  /* Botones claros */
  html.dark .btn-light,
  html.dark .btn-light * {
    color: var(--fg-dark) !important;
  }

  /* Tablas / celdas que realmente son claras (si tu tabla usa fondo oscuro, ignora) */
  /* Si tu tabla tiene fondo negro quieres que siga blanco — si tiene fondo blanco debes mantener oscuro. */
  /* Aquí asumimos que tablas mostradas con fondo blanco usan la clase .table-white o están dentro de .keep-dark-text */
  html.dark .table-white,
  html.dark .table-white th,
  html.dark .table-white td,
  html.dark .table .keep-dark-text,
  html.dark .keep-dark-text,
  html.dark .card.keep-dark-text,
  html.dark .panel.keep-dark-text {
    color: var(--fg-dark) !important;
  }

  /* Si tienes cards / contenedores con fondo blanco y quieres mantener texto oscuro,
     añade la clase keep-dark-text al elemento (ej: <div class="card keep-dark-text">) */
  html.dark .card,
  html.dark .card * {
    /* NO forzamos fondo aquí; solo protegemos texto en caso de que la card sea blanca.
       Si tus cards son oscuras por CSS, esta regla puede hacer texto oscuro; usa keep-dark-text solo donde haga falta. */
  }

  /* -----------------------
     BOTÓN FLOTANTE
     ----------------------- */
  .theme-toggle {
    position: fixed;
    right: 18px;
    bottom: 18px;
    z-index: 9999;
    width: 56px;
    height: 36px;
    border-radius: 999px;
    padding: 4px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(0,0,0,0.06));
    backdrop-filter: blur(6px);
    box-shadow: 0 6px 18px rgba(2,6,23,0.35);
    border: 1px solid rgba(255,255,255,0.06);
    cursor: pointer;
  }

  .switch{
    width: 44px;
    height: 24px;
    border-radius: 999px;
    background: linear-gradient(180deg, rgba(0,0,0,0.06), rgba(255,255,255,0.02));
    position: relative;
    display:flex;
    align-items:center;
    padding: 2px;
  }

  .knob{
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: var(--page-bg);
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    transition: transform .22s cubic-bezier(.2,.9,.3,1), background .22s;
  }

  html.dark .knob{
    transform: translateX(20px);
    background: var(--fg);
  }

  .theme-toggle svg{
    width: 14px;
    height: 14px;
    position: absolute;
    pointer-events: none;
    opacity: .9;
  }

  .icon-sun{ left: 6px; }
  .icon-moon{ right: 6px; }
</style>

<button class="theme-toggle" id="theme-toggle" aria-label="Alternar modo oscuro" title="Alternar modo oscuro" type="button">
  <div class="switch" aria-hidden="true">
    <svg class="icon-sun" viewBox="0 0 24 24" fill="none">
      <path d="M12 4V2M12 22v-2M4 12H2M22 12h-2M5 5L3.5 3.5M20.5 20.5 19 19M19 5l1.5-1.5M3.5 20.5 5 19"
        stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
      <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.4"/>
    </svg>

    <div class="knob"></div>

    <svg class="icon-moon" viewBox="0 0 24 24" fill="none">
      <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"
        stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
  </div>
</button>

<script>
(function(){
  const key = 'user-theme';
  const html = document.documentElement;
  const btn = document.getElementById('theme-toggle');

  const prefersDark = () =>
    window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;

  function setTheme(t){
    if (t === 'dark') {
      html.classList.add('dark');
      console.info('[theme-toggle] modo: dark -> clase aplicada en <html>');
    } else {
      html.classList.remove('dark');
      console.info('[theme-toggle] modo: light -> clase removida de <html>');
    }
  }

  // Init
  try {
    const saved = localStorage.getItem(key);
    setTheme(saved || (prefersDark() ? 'dark' : 'light'));
  } catch(e) {
    setTheme(prefersDark() ? 'dark' : 'light');
    console.warn('[theme-toggle] localStorage inaccesible, usando preferencia del sistema');
  }

  // Toggle
  btn.addEventListener('click', () => {
    const next = html.classList.contains('dark') ? 'light' : 'dark';
    setTheme(next);
    try { localStorage.setItem(key, next); } catch(e) { console.warn('[theme-toggle] no se pudo guardar en localStorage'); }
  });
})();
</script>
