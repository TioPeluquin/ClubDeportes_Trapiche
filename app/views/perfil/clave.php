<div class="row justify-content-center"><div class="col-12 col-md-8 col-lg-5">
  <h1 class="h4 mb-3"><?= $temporal ? 'Crea tu clave' : 'Cambiar clave' ?></h1>
  <?php if ($temporal): ?><div class="alert alert-warning">Ingresaste con una clave temporal de un solo uso. Escríbela abajo y crea tu propia clave para entrar al sistema.</div><?php endif; ?>
  <?php if ($errores): ?>
    <div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errores as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form method="post" action="<?= e(url('perfil', 'clave')) ?>" class="card card-body shadow-sm" autocomplete="off">
    <?= Csrf::field() ?>
    <div class="mb-3"><label class="form-label" for="actual"><?= $temporal ? 'Clave temporal' : 'Clave actual' ?></label><input class="form-control" type="password" id="actual" name="actual" required></div>
    <div class="mb-3"><label class="form-label" for="nueva">Clave nueva</label><input class="form-control" type="password" id="nueva" name="nueva" minlength="10" required><div class="form-text">Mínimo 10 caracteres, con letras y números.</div></div>
    <div class="mb-3"><label class="form-label" for="confirma">Repite la clave nueva</label><input class="form-control" type="password" id="confirma" name="confirma" required></div>
    <button class="btn btn-brand" type="submit">Guardar clave</button>
  </form>
</div></div>
