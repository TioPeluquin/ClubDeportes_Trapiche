<?php $tit = $tipo === 'jugadores' ? 'jugadores' : 'trabajadores'; $puedeEditar = Auth::can('planilla', 'editar'); ?>
<div class="mb-3"><h1 class="h4 mb-0">Planilla de asistencia</h1><div class="small text-secondary">Marca de una vez quién asistió a cada actividad del calendario</div></div>

<?php if ($puedeJug): ?>
<ul class="nav nav-pills mb-3">
  <li class="nav-item"><a class="nav-link planilla-tab <?= $tipo === 'jugadores' ? 'active' : '' ?>" href="<?= e(url('planilla', 'index', ['tipo' => 'jugadores'])) ?>">Jugadores</a></li>
  <li class="nav-item"><a class="nav-link planilla-tab <?= $tipo === 'trabajadores' ? 'active' : '' ?>" href="<?= e(url('planilla', 'index', ['tipo' => 'trabajadores'])) ?>">Trabajadores</a></li>
</ul>
<?php endif; ?>

<form method="get" action="<?= e(base_url() . '/index.php') ?>" class="mb-3 d-flex gap-2">
  <input type="hidden" name="c" value="planilla"><input type="hidden" name="tipo" value="<?= e($tipo) ?>">
  <select class="form-select" name="id_actividad" onchange="this.form.submit()" aria-label="Actividad">
    <?php foreach ($acts as $a): ?><option value="<?= (int)$a['id_actividad'] ?>" <?= $act && (int)$act['id_actividad'] === (int)$a['id_actividad'] ? 'selected' : '' ?>><?= e(fdate($a['fecha'])) ?> · <?= e($a['tipo_actividad']) ?> · <?= e($a['siglas']) ?></option><?php endforeach; ?>
  </select>
  <noscript><button class="btn btn-outline-secondary">Ver</button></noscript>
</form>

<?php if (!$act): ?>
  <div class="card card-body text-center text-secondary py-5">No hay actividades <?= $tipo === 'jugadores' ? 'de tipo Partido ' : '' ?>en el calendario. <a href="<?= e(url('calendario', 'crear')) ?>">Agregar una actividad</a>.</div>
<?php else: ?>
<form method="post" action="<?= e(url('planilla', 'guardar')) ?>" id="formPlanilla">
  <?= Csrf::field() ?><input type="hidden" name="tipo" value="<?= e($tipo) ?>"><input type="hidden" name="id_actividad" value="<?= (int)$act['id_actividad'] ?>">
  <div class="card">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
      <div><b><?= e($act['tipo_actividad']) ?> · <?= e($act['siglas']) ?></b> <span class="text-secondary">· <?= e(fdate($act['fecha'])) ?></span></div>
      <div class="d-flex align-items-center gap-2">
        <span class="pill" id="contador">0 de <?= count($plantel) ?></span>
        <?php if ($puedeEditar): ?><button type="button" class="btn btn-sm btn-outline-secondary" id="todos">Marcar todos</button><button type="button" class="btn btn-sm btn-outline-secondary" id="ninguno">Ninguno</button><?php endif; ?>
      </div>
    </div>
    <?php if ($tipo === 'trabajadores' && $act['tipo_actividad'] === 'Venta'): ?><div class="px-3 pt-2 small text-secondary">Para registrar ventas, el vendedor (departamento Ventas) debe estar marcado en una actividad de tipo Venta de ese día.</div><?php endif; ?>
    <ul class="list-group list-group-flush planilla">
      <?php foreach ($plantel as $p): $id = 'p' . preg_replace('/\W/', '', $p['rut']); ?>
      <li class="list-group-item p-0"><label class="d-flex align-items-center gap-3 px-3 py-3 mb-0" for="<?= e($id) ?>" style="cursor:pointer">
        <input class="form-check-input m-0 asiste" style="width:1.4rem;height:1.4rem" type="checkbox" name="asiste[]" id="<?= e($id) ?>" value="<?= e($p['rut']) ?>" <?= in_array($p['rut'], $marcados, true) ? 'checked' : '' ?> <?= $puedeEditar ? '' : 'disabled' ?>>
        <span class="flex-grow-1"><span class="fw-semibold"><?= e($p['nombre']) ?></span><br><span class="small text-secondary"><?= e($p['detalle']) ?> · <?= e($p['rut']) ?></span></span>
      </label></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php if ($puedeEditar): ?><div class="d-flex gap-2 mt-3"><button class="btn btn-brand" type="submit">Guardar asistencia</button></div><?php endif; ?>
</form>
<?php $scripts = <<<'JS'
<script>
(function () {
  var cajas = document.querySelectorAll('.asiste'), cont = document.getElementById('contador');
  function act() { var n = 0; cajas.forEach(function (c) { if (c.checked) n++; }); cont.textContent = n + ' de ' + cajas.length; }
  cajas.forEach(function (c) { c.addEventListener('change', act); });
  var t = document.getElementById('todos'), n = document.getElementById('ninguno');
  if (t) t.addEventListener('click', function () { cajas.forEach(function (c) { c.checked = true; }); act(); });
  if (n) n.addEventListener('click', function () { cajas.forEach(function (c) { c.checked = false; }); act(); });
  act();
})();
</script>
JS; ?>
<?php endif; ?>
