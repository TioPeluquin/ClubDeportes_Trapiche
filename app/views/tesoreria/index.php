<h1 class="h4 mb-3">Tesorería</h1>
<div class="row g-3 mb-4">
  <div class="col-12 col-md-4"><div class="card h-100"><div class="card-body"><div class="small text-secondary">Saldo actual</div><div class="fs-3 fw-bold <?= $saldo['saldo'] < 0 ? 'text-danger' : 'text-success' ?>"><?= e(clp($saldo['saldo'])) ?></div></div></div></div>
  <div class="col-6 col-md-4"><div class="card h-100"><div class="card-body"><div class="small text-secondary">Ingresos</div><div class="fs-4 fw-semibold"><?= e(clp($saldo['total_ingresos'])) ?></div></div></div></div>
  <div class="col-6 col-md-4"><div class="card h-100"><div class="card-body"><div class="small text-secondary">Egresos</div><div class="fs-4 fw-semibold"><?= e(clp($saldo['total_egresos'])) ?></div></div></div></div>
</div>
<h2 class="h6">Resumen mensual</h2>
<div class="card mb-4"><div class="table-responsive"><table class="table table-sm mb-0"><thead class="table-light"><tr><th>Mes</th><th class="text-end">Ingresos</th><th class="text-end">Egresos</th><th class="text-end">Resultado</th></tr></thead><tbody>
<?php foreach ($meses as $m): ?><tr><td><?= e($m['mes']) ?></td><td class="text-end"><?= e(clp($m['ingresos'])) ?></td><td class="text-end"><?= e(clp($m['egresos'])) ?></td><td class="text-end fw-semibold"><?= e(clp($m['resultado'])) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<div class="d-flex justify-content-between align-items-center mb-2"><h2 class="h6 mb-0">Últimos movimientos</h2>
  <div class="btn-group btn-group-sm"><a class="btn btn-outline-secondary <?= $tipo === '' ? 'active' : '' ?>" href="<?= e(url('tesoreria')) ?>">Todos</a>
  <a class="btn btn-outline-secondary <?= $tipo === 'ingreso' ? 'active' : '' ?>" href="<?= e(url('tesoreria', 'index', ['tipo' => 'ingreso'])) ?>">Ingresos</a>
  <a class="btn btn-outline-secondary <?= $tipo === 'egreso' ? 'active' : '' ?>" href="<?= e(url('tesoreria', 'index', ['tipo' => 'egreso'])) ?>">Egresos</a></div></div>
<div class="card"><ul class="list-group list-group-flush">
<?php foreach ($movs as $m): ?><li class="list-group-item d-flex justify-content-between"><div><div class="fw-semibold"><?= e($m['origen']) ?></div><div class="small text-secondary"><?= e(fdate($m['fecha'])) ?></div></div>
  <div class="fw-semibold <?= $m['tipo'] === 'ingreso' ? 'text-success' : 'text-danger' ?>"><?= $m['tipo'] === 'ingreso' ? '+' : '−' ?><?= e(clp($m['monto'])) ?></div></li><?php endforeach; ?></ul></div>
<div class="form-text mt-2">Los movimientos se crean solos al registrar ventas, donaciones y pagos; no se editan a mano.</div>
