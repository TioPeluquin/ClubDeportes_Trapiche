<?php $puedeCrear = Auth::can('pagos', 'crear'); $puedeEditar = Auth::can('pagos', 'editar'); $puedeEliminar = Auth::can('pagos', 'eliminar');
$cls = ['pendiente' => 'text-bg-warning', 'pagado' => 'text-bg-success', 'anulado' => 'text-bg-secondary']; ?>
<div class="d-flex justify-content-between align-items-center mb-3 gap-2">
  <div><h1 class="h4 mb-0">Pago de sueldos</h1><div class="small text-secondary"><?= count($filas) ?> registros</div></div>
  <?php if ($puedeCrear): ?><a class="btn btn-brand" href="<?= e(url('pagos', 'crear')) ?>">+ Nuevo pago</a><?php endif; ?>
</div>
<form class="mb-3 d-flex gap-2" method="get" action="<?= e(base_url() . '/index.php') ?>"><input type="hidden" name="c" value="pagos">
  <select class="form-select" name="estado"><option value="">Todos los estados</option><?php foreach ($estados as $k => $l): ?><option value="<?= e($k) ?>" <?= $estado === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select>
  <button class="btn btn-outline-secondary">Filtrar</button></form>
<?php if (!$filas): ?><div class="card"><div class="card-body text-center text-secondary py-5">No hay pagos.</div></div><?php else: ?>
<?php foreach ($filas as $f): ?>
<div class="card mb-2"><div class="card-body d-flex flex-wrap align-items-center gap-3">
  <div class="flex-grow-1" style="min-width:200px">
    <div class="fw-semibold"><?= e($f['beneficiario']) ?> <span class="badge <?= $cls[$f['estado']] ?? 'text-bg-light' ?> ms-1"><?= e($estados[$f['estado']] ?? $f['estado']) ?></span></div>
    <div class="small text-secondary"><?= e($f['tipo_beneficiario']) ?> · <?= e(fdate($f['fecha'])) ?> · autorizó <?= e($f['autorizado_por']) ?></div>
  </div>
  <div class="fw-bold fs-5"><?= e(clp($f['monto_total'])) ?></div>
  <div class="d-flex gap-2">
  <?php if ($f['estado'] === 'pendiente'): ?>
    <?php if ($puedeEditar): ?>
    <form method="post" action="<?= e(url('pagos', 'pagar')) ?>"><?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$f['id_pago'] ?>"><button class="btn btn-sm btn-success">Pagar</button></form>
    <form method="post" action="<?= e(url('pagos', 'anular')) ?>"><?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$f['id_pago'] ?>"><button class="btn btn-sm btn-outline-secondary">Anular</button></form>
    <?php endif; ?>
    <?php if ($puedeEliminar): ?><form method="post" action="<?= e(url('pagos', 'eliminar')) ?>" onsubmit="return confirm('¿Eliminar este pago pendiente?')"><?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$f['id_pago'] ?>"><button class="btn btn-sm btn-outline-danger">Eliminar</button></form><?php endif; ?>
  <?php endif; ?>
  </div>
</div></div>
<?php endforeach; endif; ?>
