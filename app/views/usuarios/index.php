<?php $ahora = time(); ?>
<div class="d-flex justify-content-between align-items-center mb-3 gap-2">
  <div><h1 class="h4 mb-0">Usuarios</h1><div class="small text-secondary">Acceso al sistema de los integrantes de la directiva</div></div>
  <?php if (Auth::can('usuarios', 'crear')): ?><a class="btn btn-brand" href="<?= e(url('usuarios', 'crear')) ?>">+ Nuevo usuario</a><?php endif; ?>
</div>
<?php foreach ($filas as $f): $tiene = $f['id_usuario'] !== null; $bloq = $tiene && $f['bloqueado_hasta'] && strtotime($f['bloqueado_hasta']) > $ahora; ?>
<div class="card mb-2"><div class="card-body d-flex flex-wrap align-items-center gap-3">
  <div class="flex-grow-1" style="min-width:210px">
    <div class="fw-semibold"><?= e($f['nombre_directiva']) ?> <span class="pill ms-1"><?= e($f['cargo']) ?></span>
      <?php if ($tiene && !(int)$f['activo']): ?><span class="badge text-bg-secondary ms-1">Desactivado</span><?php endif; ?>
      <?php if ($bloq): ?><span class="badge text-bg-warning ms-1">Bloqueado</span><?php endif; ?>
      <?php if ($tiene && (int)$f['debe_cambiar_clave']): ?><span class="badge text-bg-info ms-1">Clave temporal pendiente</span><?php endif; ?></div>
    <?php if ($tiene): ?>
      <div class="small text-secondary">Usuario <b><?= e($f['username']) ?></b> · rol <?= e($f['rol']) ?> · último acceso <?= $f['ultimo_acceso'] ? e(date('d-m-Y H:i', strtotime($f['ultimo_acceso']))) : 'nunca' ?></div>
    <?php elseif (isset($roles[$f['cargo']])): ?>
      <div class="small text-secondary">Aún no tiene usuario.</div>
    <?php else: ?>
      <div class="small text-secondary">El cargo de <?= e($f['cargo']) ?> no tiene rol en el sistema (solo Presidente, Tesorero y Secretaria).</div>
    <?php endif; ?>
  </div>
  <?php if ($tiene && Auth::can('usuarios', 'editar')): ?>
  <div class="d-flex flex-wrap gap-2">
    <form method="post" action="<?= e(url('usuarios', 'clave')) ?>" onsubmit="return confirm('Se generará una clave temporal de un solo uso para este usuario. ¿Continuar?')"><?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$f['id_usuario'] ?>"><button class="btn btn-sm btn-outline-secondary">Dar clave temporal</button></form>
    <?php if ($bloq): ?><form method="post" action="<?= e(url('usuarios', 'desbloquear')) ?>"><?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$f['id_usuario'] ?>"><button class="btn btn-sm btn-outline-secondary">Desbloquear</button></form><?php endif; ?>
    <?php if ((int)$f['id_usuario'] !== $yo): ?>
    <form method="post" action="<?= e(url('usuarios', 'estado')) ?>"><?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$f['id_usuario'] ?>"><button class="btn btn-sm <?= (int)$f['activo'] ? 'btn-outline-danger' : 'btn-outline-success' ?>"><?= (int)$f['activo'] ? 'Desactivar' : 'Activar' ?></button></form>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</div></div>
<?php endforeach; ?>
<p class="small text-secondary mt-3">Para dar acceso a otra persona: en <a href="<?= e(url('directiva')) ?>">Directiva</a> desactiva a quien tenía el cargo (solo hay un integrante activo por cargo), agrega a la nueva persona con ese cargo y luego crea su usuario aquí. Las claves se guardan cifradas (bcrypt): nadie, ni el administrador de la base de datos, puede leerlas.</p>
