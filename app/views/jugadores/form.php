<?php
$esEdicion = $modo === 'editar';
$accion = $esEdicion ? url('jugadores', 'editar', ['id' => $d['rut_jugador'] ?? '']) : url('jugadores', 'crear');
$campo = fn(string $k) => $errores[$k] ?? null;
$inv = fn(string $k) => isset($errores[$k]) ? ' is-invalid' : '';
?>
<div class="row justify-content-center"><div class="col-12 col-lg-8 col-xl-7">
  <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= e(url('jugadores')) ?>">Jugadores</a></li><li class="breadcrumb-item active"><?= e($titulo) ?></li></ol></nav>
  <h1 class="h4 mb-3"><?= e($titulo) ?></h1>

  <?php if (!empty($errores['_general'])): ?><div class="alert alert-danger"><?= e($errores['_general']) ?></div><?php endif; ?>
  <?php if ($errores && empty($errores['_general'])): ?><div class="alert alert-danger py-2">Revisa los campos marcados en rojo.</div><?php endif; ?>

  <form class="card card-body shadow-sm" method="post" action="<?= e($accion) ?>" novalidate>
    <?= Csrf::field() ?>
    <div class="row g-3">
      <div class="col-12 col-md-5">
        <label class="form-label" for="rut_jugador">RUT</label>
        <input class="form-control<?= $inv('rut_jugador') ?>" id="rut_jugador" name="rut_jugador" maxlength="12" placeholder="12345678-5" value="<?= e(old($d, 'rut_jugador')) ?>" <?= $esEdicion ? 'readonly' : 'required' ?>>
        <?php if ($campo('rut_jugador')): ?><div class="invalid-feedback"><?= e($campo('rut_jugador')) ?></div><?php endif; ?>
        <?php if ($esEdicion): ?><div class="form-text">El RUT es la clave del jugador y no se puede cambiar.</div><?php endif; ?>
      </div>
      <div class="col-12 col-md-7">
        <label class="form-label" for="nombre_jugador">Nombre completo</label>
        <input class="form-control<?= $inv('nombre_jugador') ?>" id="nombre_jugador" name="nombre_jugador" maxlength="50" value="<?= e(old($d, 'nombre_jugador')) ?>" required>
        <?php if ($campo('nombre_jugador')): ?><div class="invalid-feedback"><?= e($campo('nombre_jugador')) ?></div><?php endif; ?>
      </div>
      <div class="col-12 col-md-6">
        <label class="form-label" for="fecha_nacimiento">Fecha de nacimiento</label>
        <input class="form-control<?= $inv('fecha_nacimiento') ?>" type="date" id="fecha_nacimiento" name="fecha_nacimiento" max="<?= e(date('Y-m-d')) ?>" value="<?= e(old($d, 'fecha_nacimiento')) ?>" required>
        <?php if ($campo('fecha_nacimiento')): ?><div class="invalid-feedback"><?= e($campo('fecha_nacimiento')) ?></div><?php endif; ?>
      </div>
      <div class="col-12 col-md-6">
        <label class="form-label" for="localidad">Localidad</label>
        <input class="form-control<?= $inv('localidad') ?>" id="localidad" name="localidad" maxlength="40" value="<?= e(old($d, 'localidad')) ?>" required>
        <?php if ($campo('localidad')): ?><div class="invalid-feedback"><?= e($campo('localidad')) ?></div><?php endif; ?>
      </div>
      <div class="col-12 col-md-6">
        <label class="form-label" for="posicion">Posición</label>
        <select class="form-select<?= $inv('posicion') ?>" id="posicion" name="posicion" required>
          <option value="">Elige…</option>
          <?php foreach (JugadorValidator::POSICIONES as $p): ?><option <?= old($d, 'posicion') === $p ? 'selected' : '' ?>><?= e($p) ?></option><?php endforeach; ?>
        </select>
        <?php if ($campo('posicion')): ?><div class="invalid-feedback"><?= e($campo('posicion')) ?></div><?php endif; ?>
      </div>
      <div class="col-12 col-md-6">
        <label class="form-label" for="contrato">Tipo de contrato</label>
        <select class="form-select<?= $inv('contrato') ?>" id="contrato" name="contrato" required>
          <option value="">Elige…</option>
          <?php foreach (JugadorValidator::CONTRATOS as $p): ?><option <?= old($d, 'contrato') === $p ? 'selected' : '' ?>><?= e($p) ?></option><?php endforeach; ?>
        </select>
        <?php if ($campo('contrato')): ?><div class="invalid-feedback"><?= e($campo('contrato')) ?></div><?php endif; ?>
      </div>
      <div class="col-6 col-md-4">
        <label class="form-label" for="altura">Altura (m)</label>
        <input class="form-control<?= $inv('altura') ?>" type="number" step="0.01" min="1" max="2.5" id="altura" name="altura" placeholder="1.78" value="<?= e(old($d, 'altura')) ?>" required>
        <?php if ($campo('altura')): ?><div class="invalid-feedback"><?= e($campo('altura')) ?></div><?php endif; ?>
      </div>
      <div class="col-6 col-md-4">
        <label class="form-label" for="peso">Peso (kg)</label>
        <input class="form-control<?= $inv('peso') ?>" type="number" step="0.1" min="30" max="200" id="peso" name="peso" value="<?= e(old($d, 'peso')) ?>" required>
        <?php if ($campo('peso')): ?><div class="invalid-feedback"><?= e($campo('peso')) ?></div><?php endif; ?>
      </div>
      <div class="col-12 col-md-4">
        <label class="form-label" for="n_telefono">Teléfono</label>
        <input class="form-control<?= $inv('n_telefono') ?>" id="n_telefono" name="n_telefono" maxlength="15" placeholder="+56912345678" value="<?= e(old($d, 'n_telefono')) ?>" required>
        <?php if ($campo('n_telefono')): ?><div class="invalid-feedback"><?= e($campo('n_telefono')) ?></div><?php endif; ?>
      </div>
    </div>
    <div class="d-flex gap-2 mt-4">
      <button class="btn btn-brand" type="submit"><?= $esEdicion ? 'Guardar cambios' : 'Guardar jugador' ?></button>
      <a class="btn btn-outline-secondary" href="<?= e(url('jugadores')) ?>">Cancelar</a>
    </div>
  </form>
</div></div>
