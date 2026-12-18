<?php
// includes/bottom-nav.php — Menú inferior fijo, solo visible en móvil (CSS)
if (!function_exists('isLoggedIn')) require_once __DIR__ . '/auth.php';
$currentPage = basename($_SERVER['PHP_SELF']);

$iconosNav = [
  'inicio' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9.5 21v-6h5v6"/></svg>',
  'cama'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20v-9"/><path d="M2 17h20v3"/><path d="M2 17v-2a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2"/><path d="M6 13V9h12v4"/></svg>',
  'montana'=> '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 20 9.5 7l4 6.5L16 10l5 10z"/><circle cx="17.5" cy="5.5" r="1.6"/></svg>',
  'bici'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="5.5" cy="17" r="3.5"/><circle cx="18.5" cy="17" r="3.5"/><path d="M5.5 17 10 8h5l3.5 9"/><path d="M10 8 8.5 5H6"/><path d="M13.5 17 10 8"/></svg>',
  'lista'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>',
  'registro'=> '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10" cy="8" r="3.5"/><path d="M3.5 20c.8-3.2 3.4-5 6.5-5s5.7 1.8 6.5 5"/><path d="M18.5 5v6M15.5 8h6"/></svg>',
];

$itemsNav = isLoggedIn()
  ? [
      ['index.php',        'Inicio',       'inicio'],
      ['habitaciones.php', 'Habitaciones', 'cama'],
      ['actividades.php',  'Actividades',  'montana'],
      ['equipo.php',       'Equipo',       'bici'],
      ['mis-reservas.php', 'Reservas',     'lista'],
    ]
  : [
      ['habitaciones.php', 'Habitaciones', 'cama'],
      ['actividades.php',  'Actividades',  'montana'],
      ['equipo.php',       'Equipo',       'bici'],
      ['registro.php',     'Registro',     'registro'],
    ];
?>
<nav class="bottom-nav" aria-label="Menú principal móvil">
  <?php foreach ($itemsNav as [$href, $label, $icono]): ?>
    <a href="<?= $href ?>" class="bottom-nav-item <?= $currentPage === $href ? 'active' : '' ?>">
      <span class="bottom-nav-icon"><?= $iconosNav[$icono] ?></span>
      <span class="bottom-nav-label"><?= $label ?></span>
    </a>
  <?php endforeach; ?>
</nav>
