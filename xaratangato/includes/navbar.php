<?php
// includes/navbar.php
if (!function_exists('isLoggedIn')) require_once __DIR__ . '/auth.php';
$current = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar">
  <a href="<?= APP_URL ?>/index.php" class="navbar-brand">Xaratangato
  </a>

  <button class="nav-toggle" onclick="document.querySelector('.nav-links').classList.toggle('open')" aria-label="Menú">
    <span></span><span></span><span></span>
  </button>

  <ul class="nav-links" id="navLinks">
    <?php if (isLoggedIn()): ?>
      <li><a href="index.php" class="<?= $current==='index.php'?'active':'' ?>">Inicio</a></li>
      <li><a href="habitaciones.php" class="<?= $current==='habitaciones.php'?'active':'' ?>">Habitaciones</a></li>
      <li><a href="actividades.php" class="<?= $current==='actividades.php'?'active':'' ?>">Actividades</a></li>
      <li><a href="equipo.php" class="<?= $current==='equipo.php'?'active':'' ?>">Equipo</a></li>
      <li><a href="mis-reservas.php" class="<?= $current==='mis-reservas.php'?'active':'' ?>">Mis Reservas</a></li>
      <?php if (isAdmin()): ?>
        <li><a href="admin.php"    class="<?= $current==='admin.php'   ?'active':'' ?>">Reservas</a></li>
        <li><a href="catalogo.php" class="<?= $current==='catalogo.php'?'active':'' ?>">Catálogo</a></li>
      <?php endif; ?>
      <li>
        <div class="user-badge">
          <div class="avatar"><?= strtoupper(substr($_SESSION['nombre'],0,1)) ?></div>
          <span><?= htmlspecialchars($_SESSION['nombre']) ?></span>
        </div>
      </li>
      <li><a href="logout.php">Salir</a></li>
    <?php else: ?>
      <li><a href="login.php">Iniciar sesión</a></li>
      <li><a href="registro.php" class="btn-reservar">Registro</a></li>
    <?php endif; ?>
  </ul>
</nav>
<?php
// includes/bottom-nav.php — Menú inferior fijo, solo visible en móvil (CSS)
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
