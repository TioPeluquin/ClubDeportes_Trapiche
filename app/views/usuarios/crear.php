<div class="row justify-content-center"><div class="col-12 col-md-9 col-lg-6">
  <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= e(url('usuarios')) ?>">Usuarios</a></li><li class="breadcrumb-item active">Nuevo usuario</li></ol></nav>
  <h1 class="h4 mb-3">Nuevo usuario</h1>
  <?php if (!empty($errores['_general'])): ?><div class="alert alert-danger"><?= e($errores['_general']) ?></div><?php endif; ?>
  <?php if (!$elegibles): ?>
    <div class="card card-body">Todos los integrantes con cargo Presidente, Tesorero o Secretaria ya tienen usuario. Para sumar a alguien, agrégalo primero en <a href="<?= e(url('directiva')) ?>">Directiva</a>.</div>
  <?php else: ?>
  <form method="post" action="<?= e(url('usuarios', 'crear')) ?>" class="card card-body shadow-sm" autocomplete="off" novalidate>
    <?= Csrf::field() ?>
    <div class="mb-3"><label class="form-label" for="rut_directiva">Integrante de la directiva</label>
      <select class="form-select <?= isset($errores['rut_directiva']) ? 'is-invalid' : '' ?>" id="rut_directiva" name="rut_directiva"><option value="">Elige…</option>
        <?php foreach ($elegibles as $d): ?><option value="<?= e($d['rut_directiva']) ?>" <?= $datos['rut_directiva'] === $d['rut_directiva'] ? 'selected' : '' ?>><?= e($d['nombre_directiva']) ?> · <?= e($d['cargo']) ?></option><?php endforeach; ?></select>
      <?php if (isset($errores['rut_directiva'])): ?><div class="invalid-feedback"><?= e($errores['rut_directiva']) ?></div><?php endif; ?>
      <div class="form-text">El rol del usuario es el de su cargo (no se elige aparte).</div></div>
    <div class="mb-3"><label class="form-label" for="username">Nombre de usuario</label>
      <input class="form-control <?= isset($errores['username']) ? 'is-invalid' : '' ?>" id="username" name="username" value="<?= e($datos['username']) ?>" maxlength="30" autocapitalize="none">
      <?php if (isset($errores['username'])): ?><div class="invalid-feedback"><?= e($errores['username']) ?></div><?php endif; ?></div>
    <div class="mb-3"><label class="form-label" for="clave">Clave inicial</label>
      <input class="form-control <?= isset($errores['clave']) ? 'is-invalid' : '' ?>" type="password" id="clave" name="clave" minlength="10">
      <?php if (isset($errores['clave'])): ?><div class="invalid-feedback"><?= e($errores['clave']) ?></div><?php endif; ?>
      <div class="form-text">Déjala vacía para generar una segura; se mostrará una sola vez. Si la escribes: mínimo 10 caracteres con letras y números.</div></div>
    <div class="d-flex gap-2"><button class="btn btn-brand" type="submit">Crear usuario</button><a class="btn btn-outline-secondary" href="<?= e(url('usuarios')) ?>">Cancelar</a></div>
  </form>
  <?php endif; ?>
</div></div>
