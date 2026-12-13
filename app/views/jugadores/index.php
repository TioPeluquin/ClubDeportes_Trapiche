<?php
$puedeCrear = Auth::can('jugadores', 'crear');
$puedeEditar = Auth::can('jugadores', 'editar');
$puedeEliminar = Auth::can('jugadores', 'eliminar');
$link = fn(int $p) => url('jugadores', 'index', array_filter(['q' => $q, 'contrato' => $contrato, 'posicion' => $posicion, 'p' => $p > 1 ? $p : null], fn($v) => $v !== '' && $v !== null));
$claseContrato = ['Pagado' => 'text-success', 'No pagado' => 'text-secondary', 'Invitado' => 'text-warning'];
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <div><h1 class="h4 mb-0">Lista de jugadores</h1><div class="small text-secondary"><?= (int)$total ?> en total</div></div>
  <?php if ($puedeCrear): ?><a class="btn btn-brand" href="<?= e(url('jugadores', 'crear')) ?>">+ Nuevo jugador</a><?php endif; ?>
</div>

<form class="row g-2 mb-3" method="get" action="<?= e(base_url() . '/index.php') ?>">
  <input type="hidden" name="c" value="jugadores">
  <div class="col-12 col-md-5"><input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Buscar por nombre, RUT o localidad"></div>
  <div class="col-6 col-md-3">
    <select class="form-select" name="posicion"><option value="">Todas las posiciones</option>
      <?php foreach (JugadorValidator::POSICIONES as $p): ?><option <?= $posicion === $p ? 'selected' : '' ?>><?= e($p) ?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="col-6 col-md-2">
    <select class="form-select" name="contrato"><option value="">Contratos</option>
      <?php foreach (JugadorValidator::CONTRATOS as $p): ?><option <?= $contrato === $p ? 'selected' : '' ?>><?= e($p) ?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="col-12 col-md-2 d-flex gap-2">
    <button class="btn btn-outline-secondary flex-fill" type="submit">Filtrar</button>
    <?php if ($q !== '' || $contrato !== '' || $posicion !== ''): ?><a class="btn btn-outline-secondary" href="<?= e(url('jugadores')) ?>" title="Limpiar">✕</a><?php endif; ?>
  </div>
</form>

<?php if (!$filas): ?>
  <div class="card"><div class="card-body text-center text-secondary py-5">No hay jugadores que coincidan.</div></div>
<?php else: ?>

<!-- Tabla (pantallas medianas y grandes) -->
<div class="card d-none d-md-block"><div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr>
      <th>RUT</th><th>Nombre</th><th>Posición</th><th>Localidad</th><th>Nacimiento</th><th class="text-end">Altura</th><th class="text-end">Peso</th><th>Contrato</th><th class="text-end">Acciones</th>
    </tr></thead>
    <tbody>
    <?php foreach ($filas as $j): ?>
      <tr>
        <td class="text-nowrap"><?= e($j['rut_jugador']) ?></td>
        <td><a class="text-decoration-none fw-semibold" href="<?= e(url('jugadores', 'ver', ['id' => $j['rut_jugador']])) ?>"><?= e($j['nombre_jugador']) ?></a></td>
        <td><?= e($j['posicion']) ?></td>
        <td><?= e($j['localidad']) ?></td>
        <td class="text-nowrap"><?= e(fdate($j['fecha_nacimiento'])) ?></td>
        <td class="text-end text-nowrap"><?= number_format((float)$j["altura"], 2, ",", "") ?> m</td>
        <td class="text-end text-nowrap"><?= number_format((float)$j["peso"], 1, ",", "") ?> kg</td>
        <td><span class="pill <?= e($claseContrato[$j['contrato']] ?? '') ?>"><?= e($j['contrato']) ?></span></td>
        <td class="text-end text-nowrap">
          <?php if ($puedeEditar): ?><a class="btn btn-sm btn-outline-secondary" href="<?= e(url('jugadores', 'editar', ['id' => $j['rut_jugador']])) ?>">Editar</a><?php endif; ?>
          <?php if ($puedeEliminar): ?><button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#modalEliminar" data-rut="<?= e($j['rut_jugador']) ?>" data-nombre="<?= e($j['nombre_jugador']) ?>">Eliminar</button><?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div></div>

<!-- Tarjetas (celular) -->
<div class="d-md-none">
<?php foreach ($filas as $j): ?>
  <div class="card card-jugador mb-2"><div class="card-body">
    <div class="d-flex justify-content-between gap-2">
      <div><a class="fw-semibold text-decoration-none" href="<?= e(url('jugadores', 'ver', ['id' => $j['rut_jugador']])) ?>"><?= e($j['nombre_jugador']) ?></a><div class="small text-secondary"><?= e($j['rut_jugador']) ?></div></div>
      <span class="pill align-self-start <?= e($claseContrato[$j['contrato']] ?? '') ?>"><?= e($j['contrato']) ?></span>
    </div>
    <dl class="mt-2">
      <div><dt>Posición</dt><dd><?= e($j['posicion']) ?></dd></div>
      <div><dt>Localidad</dt><dd><?= e($j['localidad']) ?></dd></div>
      <div><dt>Nacimiento</dt><dd><?= e(fdate($j['fecha_nacimiento'])) ?></dd></div>
      <div><dt>Teléfono</dt><dd><?= e($j['n_telefono']) ?></dd></div>
      <div><dt>Altura</dt><dd><?= number_format((float)$j['altura'], 2, ',', '') ?> m</dd></div>
      <div><dt>Peso</dt><dd><?= number_format((float)$j['peso'], 1, ',', '') ?> kg</dd></div>
    </dl>
    <?php if ($puedeEditar || $puedeEliminar): ?>
    <div class="d-flex gap-2 mt-3">
      <?php if ($puedeEditar): ?><a class="btn btn-sm btn-outline-secondary flex-fill" href="<?= e(url('jugadores', 'editar', ['id' => $j['rut_jugador']])) ?>">Editar</a><?php endif; ?>
      <?php if ($puedeEliminar): ?><button class="btn btn-sm btn-outline-danger flex-fill" type="button" data-bs-toggle="modal" data-bs-target="#modalEliminar" data-rut="<?= e($j['rut_jugador']) ?>" data-nombre="<?= e($j['nombre_jugador']) ?>">Eliminar</button><?php endif; ?>
    </div>
    <?php endif; ?>
  </div></div>
<?php endforeach; ?>
</div>

<?php if ($paginas > 1): ?>
<nav class="mt-3" aria-label="Páginas"><ul class="pagination justify-content-center flex-wrap mb-0">
  <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($link($pagina - 1)) ?>">«</a></li>
  <?php for ($i = 1; $i <= $paginas; $i++): ?>
    <li class="page-item <?= $i === $pagina ? 'active' : '' ?>"><a class="page-link" href="<?= e($link($i)) ?>"><?= $i ?></a></li>
  <?php endfor; ?>
  <li class="page-item <?= $pagina >= $paginas ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($link($pagina + 1)) ?>">»</a></li>
</ul></nav>
<?php endif; ?>
<?php endif; ?>

<?php if ($puedeEliminar): ?>
<!-- Confirmación de eliminación (un solo modal para todas las filas) -->
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="<?= e(url('jugadores', 'eliminar')) ?>">
  <?= Csrf::field() ?><input type="hidden" name="rut_jugador" id="delRut">
  <div class="modal-header"><h2 class="modal-title h5">¿Eliminar jugador?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
  <div class="modal-body">Se eliminará a <b id="delNombre"></b>. Esta acción no se puede deshacer. Si el jugador tiene asistencias o pagos, la base de datos no lo permitirá.</div>
  <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button><button type="submit" class="btn btn-danger">Eliminar</button></div>
</form></div></div>
<?php
$scripts = <<<'JS'
<script>
document.getElementById('modalEliminar').addEventListener('show.bs.modal', function (ev) {
  var b = ev.relatedTarget;
  document.getElementById('delRut').value = b.getAttribute('data-rut');
  document.getElementById('delNombre').textContent = b.getAttribute('data-nombre');
});
</script>
JS;
endif; ?>
