<?php
$puedeCrear    = Auth::can($modulo, 'crear');
$puedeEditar   = Auth::can($modulo, 'editar');
$puedeEliminar = Auth::can($modulo, 'eliminar');
$pk = $d['pk'];
$link = function (int $p) use ($modulo, $q, $filtros) {
    $params = ['q' => $q, 'p' => $p > 1 ? $p : null];
    foreach ($filtros as $col => $v) { $params['f_' . $col] = $v; }
    return url($modulo, 'index', array_filter($params, fn($x) => $x !== '' && $x !== null));
};
/** Da formato a una celda según el tipo de columna. */
$fmt = function (array $fila, array $col): string {
    $v = $fila[$col[0]] ?? null;
    if (($col[2] ?? '') === 'img') {
        return $v ? '<img src="' . e(base_url() . '/' . $v) . '" alt="" class="rounded" style="width:44px;height:44px;object-fit:cover">'
                  : '<span class="d-inline-flex align-items-center justify-content-center rounded bg-light text-secondary" style="width:44px;height:44px">' . Icons::svg('productos', 22) . '</span>';
    }
    if ($v === null || $v === '') { return '—'; }
    return match ($col[2] ?? 'texto') {
        'fecha' => e(fdate($v)),
        'clp'   => e(clp($v)),
        'bool'  => $v ? 'Sí' : 'No',
        'mapa'  => e($col['mapa'][$v] ?? $v),
        'num'   => e(number_format((float)$v, 0, ',', '.')),
        default => e($v),
    };
};
$colTitulo = $d['titulo']; $colBadge = $d['badge'] ?? null;
$otras = array_values(array_filter($d['columnas'], fn($c) => $c[0] !== $colTitulo && $c[0] !== $colBadge));
$badgeCol = null; $tituloCol = null;
foreach ($d['columnas'] as $c) { if ($c[0] === $colBadge) { $badgeCol = $c; } if ($c[0] === $colTitulo) { $tituloCol = $c; } }
$colEtiqueta = $d['etiqueta'] ?? $colTitulo;
?>
<div class="d-flex justify-content-between align-items-center mb-3 gap-2">
  <div><h1 class="h4 mb-0"><?= e($d['plural']) ?></h1><div class="small text-secondary"><?= (int)$total ?> en total</div></div>
  <?php if ($puedeCrear): ?><a class="btn btn-brand" href="<?= e(url($modulo, 'crear')) ?>">+ <?= $d['genero'] === 'a' ? 'Nueva' : 'Nuevo' ?> <?= e($d['singular']) ?></a><?php endif; ?>
</div>

<form class="row g-2 mb-3" method="get" action="<?= e(base_url() . '/index.php') ?>">
  <input type="hidden" name="c" value="<?= e($modulo) ?>">
  <?php if (!empty($d['buscar'])): ?>
  <div class="col-12 col-md"><input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Buscar…"></div>
  <?php endif; ?>
  <?php foreach (($d['filtros'] ?? []) as $col => $f): ?>
  <div class="col-6 col-md-3">
    <select class="form-select" name="f_<?= e($col) ?>"><option value=""><?= e($f['label']) ?></option>
      <?php foreach ($f['opciones'] as $val => $lab): ?><option value="<?= e($val) ?>" <?= (string)$filtros[$col] === (string)$val ? 'selected' : '' ?>><?= e($lab) ?></option><?php endforeach; ?>
    </select>
  </div>
  <?php endforeach; ?>
  <div class="col-12 col-md-auto d-flex gap-2">
    <button class="btn btn-outline-secondary flex-fill" type="submit">Filtrar</button>
    <?php if ($q !== '' || array_filter($filtros, fn($v) => $v !== '')): ?><a class="btn btn-outline-secondary" href="<?= e(url($modulo)) ?>" title="Limpiar">×</a><?php endif; ?>
  </div>
</form>

<?php if (!$filas): ?>
  <div class="card"><div class="card-body text-center text-secondary py-5">No hay registros que coincidan.</div></div>
<?php else: ?>

<!-- Tabla (pantallas medianas y grandes) -->
<div class="card d-none d-md-block"><div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr>
      <?php foreach ($d['columnas'] as $c): ?><th class="<?= in_array($c[2] ?? '', ['clp', 'num'], true) ? 'text-end' : '' ?>"><?= e($c[1]) ?></th><?php endforeach; ?>
      <?php if ($puedeEditar || $puedeEliminar): ?><th class="text-end">Acciones</th><?php endif; ?>
    </tr></thead>
    <tbody>
    <?php foreach ($filas as $f): ?>
      <tr>
        <?php foreach ($d['columnas'] as $c): ?>
          <?php if ($c[0] === $colTitulo): ?><td class="fw-semibold"><?= $fmt($f, $c) ?></td>
          <?php elseif ($c[0] === $colBadge): ?><td><span class="pill"><?= $fmt($f, $c) ?></span></td>
          <?php else: ?><td class="text-nowrap <?= in_array($c[2] ?? '', ['clp', 'num'], true) ? 'text-end' : '' ?>"><?= $fmt($f, $c) ?></td><?php endif; ?>
        <?php endforeach; ?>
        <?php if ($puedeEditar || $puedeEliminar): ?>
        <td class="text-end text-nowrap">
          <?php if ($puedeEditar): ?><a class="btn btn-sm btn-outline-secondary" href="<?= e(url($modulo, 'editar', ['id' => $f[$pk]])) ?>">Editar</a><?php endif; ?>
          <?php if ($puedeEliminar): ?><button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#modalEliminar" data-id="<?= e($f[$pk]) ?>" data-nombre="<?= e($f[$colEtiqueta]) ?>">Eliminar</button><?php endif; ?>
        </td>
        <?php endif; ?>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div></div>

<!-- Tarjetas (celular) -->
<div class="d-md-none">
<?php foreach ($filas as $f): ?>
  <div class="card card-jugador mb-2"><div class="card-body">
    <div class="d-flex justify-content-between gap-2">
      <div class="fw-semibold"><?= $fmt($f, $tituloCol) ?></div>
      <?php if ($badgeCol): ?><span class="pill align-self-start"><?= $fmt($f, $badgeCol) ?></span><?php endif; ?>
    </div>
    <dl class="mt-2">
      <?php foreach ($otras as $c): ?><div><dt><?= e($c[1]) ?></dt><dd><?= $fmt($f, $c) ?></dd></div><?php endforeach; ?>
    </dl>
    <?php if ($puedeEditar || $puedeEliminar): ?>
    <div class="d-flex gap-2 mt-3">
      <?php if ($puedeEditar): ?><a class="btn btn-sm btn-outline-secondary flex-fill" href="<?= e(url($modulo, 'editar', ['id' => $f[$pk]])) ?>">Editar</a><?php endif; ?>
      <?php if ($puedeEliminar): ?><button class="btn btn-sm btn-outline-danger flex-fill" type="button" data-bs-toggle="modal" data-bs-target="#modalEliminar" data-id="<?= e($f[$pk]) ?>" data-nombre="<?= e($f[$colEtiqueta]) ?>">Eliminar</button><?php endif; ?>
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
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="<?= e(url($modulo, 'eliminar')) ?>">
  <?= Csrf::field() ?><input type="hidden" name="id" id="delId">
  <div class="modal-header"><h2 class="modal-title h5">¿Eliminar <?= e($d['singular']) ?>?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
  <div class="modal-body">Se eliminará <b id="delNombre"></b>. No se puede deshacer. Si está siendo usad<?= $d['genero'] === 'a' ? 'a' : 'o' ?> por otros datos, la base de datos no lo permitirá.</div>
  <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button><button type="submit" class="btn btn-danger">Eliminar</button></div>
</form></div></div>
<?php
$scripts = <<<'JS'
<script>
document.getElementById('modalEliminar').addEventListener('show.bs.modal', function (ev) {
  var b = ev.relatedTarget;
  document.getElementById('delId').value = b.getAttribute('data-id');
  document.getElementById('delNombre').textContent = b.getAttribute('data-nombre');
});
</script>
JS;
endif; ?>
