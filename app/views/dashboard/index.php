<?php $fin = isset($saldo); ?>
<p class="text-secondary">Hoy es <?= e(fdate(date('Y-m-d'))) ?>. Sesión como <b><?= e($user['rol']) ?></b>.</p>

<?php if ($fin): ?>
  <div class="hero p-4 mb-3">
    <div class="small opacity-75">Saldo de tesorería</div>
    <div class="display-5 fw-bold"><?= e(clp($saldo['saldo'])) ?></div>
    <div class="small opacity-75">Ingresos <?= e(clp($saldo['total_ingresos'])) ?> · Egresos <?= e(clp($saldo['total_egresos'])) ?></div>
  </div>
  <div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="card kpi h-100"><div class="card-body"><div class="fs-3 fw-bold"><?= (int)$ventas['n'] ?></div><div class="small text-secondary">Ventas · <?= e(clp($ventas['total'])) ?></div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card kpi h-100"><div class="card-body"><div class="fs-3 fw-bold"><?= (int)$pendientes['n'] ?></div><div class="small text-secondary">Pagos pendientes · <?= e(clp($pendientes['total'])) ?></div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card kpi h-100"><div class="card-body"><div class="fs-3 fw-bold"><?= (int)$jugadores['n'] ?></div><div class="small text-secondary">Jugadores</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card kpi h-100"><div class="card-body"><div class="fs-3 fw-bold"><?= (int)$jugadores['pagados'] ?></div><div class="small text-secondary">Con contrato pagado</div></div></div></div>
  </div>
<?php else: ?>
  <div class="row g-3 mb-3">
    <div class="col-6"><div class="card kpi h-100"><div class="card-body"><div class="fs-3 fw-bold"><?= (int)$jugadores['n'] ?></div><div class="small text-secondary">Jugadores</div></div></div></div>
    <div class="col-6"><div class="card kpi h-100"><div class="card-body"><div class="fs-3 fw-bold"><?= (int)$jugadores['pagados'] ?></div><div class="small text-secondary">Con contrato pagado</div></div></div></div>
  </div>
<?php endif; ?>

<div class="row g-3">
  <?php if ($fin): ?>
  <div class="col-lg-6"><div class="card h-100"><div class="card-body">
    <h2 class="h6">⚠️ Stock bajo</h2>
    <?php if (!$stock): ?><div class="text-secondary small">Todo en orden.</div><?php endif; ?>
    <?php foreach ($stock as $p): ?><div class="small"><?= e($p['nombre']) ?>: quedan <b><?= (int)$p['stock'] ?></b></div><?php endforeach; ?>
  </div></div></div>
  <div class="col-lg-6"><div class="card h-100"><div class="card-body">
    <h2 class="h6">Últimos movimientos</h2>
    <?php foreach ($movs as $m): ?>
      <div class="d-flex justify-content-between small border-bottom py-1">
        <span><?= e(fdate($m['fecha'])) ?> · <?= $m['tipo'] === 'ingreso' ? '⬆️ Ingreso' : '⬇️ Egreso' ?></span>
        <b class="<?= $m['tipo'] === 'ingreso' ? 'text-success' : 'text-danger' ?>"><?= $m['tipo'] === 'ingreso' ? '+' : '−' ?><?= e(clp($m['monto'])) ?></b>
      </div>
    <?php endforeach; ?>
  </div></div></div>
  <?php endif; ?>
  <div class="col-12"><div class="card"><div class="card-body">
    <h2 class="h6">📅 Próximas actividades</h2>
    <?php if (!$proximas): ?><div class="text-secondary small">No hay actividades programadas.</div><?php endif; ?>
    <?php foreach ($proximas as $a): ?><div class="small"><?= e(fdate($a['fecha'])) ?> · <?= e($a['tipo_actividad']) ?> · <?= e($a['asociacion']) ?></div><?php endforeach; ?>
  </div></div></div>
</div>
