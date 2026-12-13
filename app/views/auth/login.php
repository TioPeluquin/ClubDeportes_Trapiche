<div class="text-center mb-4">
  <div class="logo mx-auto mb-3">⚽</div>
  <h1 class="h3"><?= e(cfg('app','name')) ?></h1>
  <p class="text-secondary mb-0">Sistema de gestión del club</p>
</div>
<div class="card shadow-sm">
  <div class="card-body p-4">
    <?php if ($error): ?><div class="alert alert-danger py-2" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="<?= e(url('auth', 'login')) ?>" autocomplete="off">
      <?= Csrf::field() ?>
      <div class="mb-3">
        <label class="form-label" for="username">Usuario</label>
        <input class="form-control form-control-lg" id="username" name="username" value="<?= e($username) ?>" required autofocus autocapitalize="none">
      </div>
      <div class="mb-4">
        <label class="form-label" for="password">Clave</label>
        <input class="form-control form-control-lg" type="password" id="password" name="password" required>
      </div>
      <button class="btn btn-brand btn-lg w-100" type="submit">Ingresar</button>
    </form>
  </div>
</div>
