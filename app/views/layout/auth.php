<?php /** Layout sin menú (login y errores sin sesión). */ ?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo ?? '') ?> · <?= e(cfg('app','name')) ?></title>
  <script>try{if(sessionStorage.getItem("pitch")){document.documentElement.classList.add("pitch-static")}else{sessionStorage.setItem("pitch","1")}}catch(e){}</script>
  <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="login-body">
  <?php include __DIR__ . '/pitch.php'; ?>
  <div class="login-wrap">
    <div class="login-card">
      <?php foreach (flashes() as [$tipo, $msg]): ?>
        <div class="alert alert-<?= e($tipo) ?>" role="alert"><?= e($msg) ?></div>
      <?php endforeach; ?>
      <?= $contenido ?>
    </div>
  </div>
  <script src="<?= e(asset('vendor/bootstrap.bundle.min.js')) ?>"></script>
</body>
</html>
