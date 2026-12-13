<?php
/** Layout principal: menú lateral (en celular se abre con el botón ☰), mensajes y contenido. */
$cActual = $_GET['c'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo ?? '') ?> · <?= e(cfg('app','name')) ?></title>
  <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body>
<div class="d-lg-flex">

  <!-- Menú lateral -->
  <aside class="offcanvas-lg offcanvas-start sidebar" tabindex="-1" id="menu">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title"><?= e(cfg('app','name')) ?></h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#menu" aria-label="Cerrar"></button>
    </div>
    <div class="offcanvas-body d-block p-3">
      <div class="d-none d-lg-flex align-items-center gap-2 mb-3">
        <div class="logo" style="width:40px;height:40px;font-size:20px;border-radius:12px">⚽</div>
        <b class="lh-sm"><?= e(cfg('app','name')) ?></b>
      </div>
      <nav class="nav flex-column gap-1">
        <?php foreach (Auth::menu() as $mod => $def): ?>
          <?php if ($def['listo']): ?>
            <a class="nav-link <?= $cActual === $mod ? 'active' : '' ?>" href="<?= e(url($mod)) ?>"><span><?= $def['icon'] ?></span><?= e($def['label']) ?></a>
          <?php else: ?>
            <span class="nav-link disabled"><span><?= $def['icon'] ?></span><?= e($def['label']) ?><span class="badge text-bg-light border ms-auto">pronto</span></span>
          <?php endif; ?>
        <?php endforeach; ?>
      </nav>
    </div>
  </aside>

  <div class="flex-grow-1" style="min-width:0">
    <!-- Barra superior -->
    <header class="navbar navbar-brand-bar navbar-dark sticky-top px-3">
      <div class="d-flex align-items-center gap-2">
        <button class="btn btn-outline-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menu" aria-controls="menu" aria-label="Abrir menú">☰</button>
        <span class="navbar-text text-white fw-semibold"><?= e($titulo ?? '') ?></span>
      </div>
      <div class="dropdown">
        <button class="btn btn-sm btn-outline-light dropdown-toggle" data-bs-toggle="dropdown"><?= e($user['nombre'] ?? '') ?> · <?= e($user['rol'] ?? '') ?></button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="<?= e(url('perfil', 'clave')) ?>">Cambiar clave</a></li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <form method="post" action="<?= e(url('auth', 'logout')) ?>"><?= Csrf::field() ?>
              <button class="dropdown-item" type="submit">Cerrar sesión</button>
            </form>
          </li>
        </ul>
      </div>
    </header>

    <main class="container-xxl py-3 pb-5">
      <?php foreach (flashes() as [$tipo, $msg]): ?>
        <div class="alert alert-<?= e($tipo) ?> alert-dismissible fade show" role="alert">
          <?= e($msg) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
      <?php endforeach; ?>
      <?= $contenido ?>
    </main>
  </div>
</div>
<script src="<?= e(asset('vendor/bootstrap.bundle.min.js')) ?>"></script>
<?php if (!empty($scripts)) echo $scripts; ?>
</body>
</html>
