<?php
$fin = isset($saldo);
$meses = ['', 'ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
$hoy = date('Y-m-d');
$linea = ['Delantero' => ['Delanteros', 80], 'Mediocampista' => ['Mediocampistas', 148], 'Defensa' => ['Defensas', 216], 'Arquero' => ['Arqueros', 345]];
$porPos = [];
foreach ($plantel as $j) { $porPos[$j['posicion']][] = $j; }
$iniciales = fn(string $n) => mb_strtoupper(mb_substr(trim($n), 0, 1) . (mb_substr(strrchr(' ' . trim($n), ' '), 1, 1) ?: ''));
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
  <div>
    <h1 class="h3 mb-0">Hola, <?= e(explode(' ', trim($user['nombre']))[0]) ?></h1>
    <div class="text-secondary"><?= e(fdate($hoy)) ?></div>
  </div>
  <span class="pill text-capitalize"><?= e($user['rol']) ?></span>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-7">
    <?php if ($fin): ?>
    <section class="marcador mb-3" aria-label="Caja del club">
      <div class="marcador-head">Caja del club</div>
      <div class="marcador-saldo"><?= e(clp($saldo['saldo'])) ?></div>
      <div class="marcador-grid">
        <div><span>Ingresos</span><b><?= e(clp($saldo['total_ingresos'])) ?></b></div>
        <div><span>Egresos</span><b><?= e(clp($saldo['total_egresos'])) ?></b></div>
        <div><span>Ventas (<?= (int)$ventas['n'] ?>)</span><b><?= e(clp($ventas['total'])) ?></b></div>
        <div><span>Pagos pendientes (<?= (int)$pendientes['n'] ?>)</span><b><?= e(clp($pendientes['total'])) ?></b></div>
      </div>
    </section>
    <?php endif; ?>
    <section class="card"><div class="card-body">
      <h2 class="h6 mb-3">Calendario del club</h2>
      <?php if (!$proximas): ?><div class="text-secondary">No hay actividades programadas. Agrégalas en Calendario.</div><?php endif; ?>
      <?php foreach ($proximas as $a): $t = strtotime($a['fecha']); $esHoy = $a['fecha'] === $hoy; ?>
        <div class="fixture <?= $esHoy ? 'fixture-hoy' : '' ?>">
          <div class="fixture-fecha"><b><?= (int)date('j', $t) ?></b><span><?= e($meses[(int)date('n', $t)]) ?></span></div>
          <div class="flex-grow-1"><div class="fw-semibold"><?= e($a['tipo_actividad']) ?> · <?= e($a['asociacion']) ?></div>
            <div class="small text-secondary"><?= $esHoy ? 'Hoy' : e(fdate($a['fecha'])) ?></div></div>
        </div>
      <?php endforeach; ?>
    </div></section>
  </div>

  <div class="col-lg-5">
    <section class="card pizarra h-100" aria-label="Plantel por posición">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-baseline mb-2">
          <h2 class="h6 mb-0">Plantel en la pizarra</h2>
          <span class="small text-secondary"><?= (int)$jugadores['n'] ?> jugadores · <?= (int)$jugadores['pagados'] ?> con contrato pagado</span>
        </div>
        <svg viewBox="0 0 320 400" class="w-100" role="img" aria-label="Jugadores del plantel ubicados por línea">
          <?php for ($i = 0; $i < 8; $i++): ?><rect x="0" y="<?= $i * 50 ?>" width="320" height="50" fill="<?= $i % 2 ? '#0f432c' : '#124a31' ?>"/><?php endfor; ?>
          <g fill="none" stroke="rgba(255,255,255,.45)" stroke-width="1.6" stroke-linecap="round">
            <rect x="12" y="12" width="296" height="376" rx="2"/>
            <path d="M110 12 a50 50 0 0 0 100 0"/>
            <path d="M70 388 V278 H250 V388"/><path d="M120 388 V350 H200 V388"/>
            <path d="M122 278 a40 40 0 0 1 76 0"/>
          </g>
          <?php foreach ($linea as $pos => [$plural, $y]): $lista = $porPos[$pos] ?? []; $n = count($lista); $mostrar = array_slice($lista, 0, 8);
                $gap = $mostrar ? min(48, 230 / max(count($mostrar), 1)) : 0; $x0 = 160 - $gap * (count($mostrar) - 1) / 2; ?>
            <text x="26" y="<?= $y - 24 ?>" fill="rgba(255,255,255,.85)" font-size="11" font-family="Bahnschrift, 'Segoe UI', system-ui, sans-serif"><?= e($plural) ?> · <?= $n ?></text>
            <?php foreach ($mostrar as $k => $j): $cx = $x0 + $k * $gap; $pag = $j['contrato'] === 'Pagado'; ?>
              <g><title><?= e($j['nombre_jugador'] . ' · ' . $j['contrato']) ?></title>
                <circle cx="<?= round($cx, 1) ?>" cy="<?= $y ?>" r="14" fill="<?= $pag ? '#f3f6ef' : 'rgba(255,255,255,.08)' ?>" stroke="#f3f6ef" stroke-width="1.6"/>
                <text x="<?= round($cx, 1) ?>" y="<?= $y + 4 ?>" text-anchor="middle" font-size="10" font-weight="700" fill="<?= $pag ? '#0d3a27' : '#f3f6ef' ?>" font-family="Bahnschrift, 'Segoe UI', system-ui, sans-serif"><?= e($iniciales($j['nombre_jugador'])) ?></text></g>
            <?php endforeach; ?>
            <?php if ($n > 8): ?><text x="296" y="<?= $y + 4 ?>" text-anchor="end" fill="#f3f6ef" font-size="11">+<?= $n - 8 ?></text><?php endif; ?>
            <?php if ($n === 0): ?><text x="160" y="<?= $y + 4 ?>" text-anchor="middle" fill="rgba(255,255,255,.55)" font-size="11">Sin jugadores</text><?php endif; ?>
          <?php endforeach; ?>
        </svg>
        <div class="small text-secondary d-flex gap-3 mt-2"><span><span class="dot dot-full"></span> Contrato pagado</span><span><span class="dot"></span> Invitado o no pagado</span></div>
      </div>
    </section>
  </div>
</div>

<?php if ($fin): ?>
<div class="row g-3">
  <div class="col-md-5">
    <section class="card h-100"><div class="card-body">
      <h2 class="h6 mb-3">Stock bajo</h2>
      <?php if (!$stock): ?><div class="text-secondary">Todos los productos tienen stock suficiente.</div><?php endif; ?>
      <?php foreach ($stock as $p): ?>
        <div class="d-flex align-items-center gap-2 mb-2"><span class="tarjeta tarjeta-amarilla" aria-hidden="true"></span>
          <div class="small"><b><?= e($p['nombre']) ?></b><br>quedan <?= (int)$p['stock'] ?></div></div>
      <?php endforeach; ?>
    </div></section>
  </div>
  <div class="col-md-7">
    <section class="card h-100"><div class="card-body">
      <h2 class="h6 mb-3">Últimos movimientos</h2>
      <?php foreach ($movs as $m): ?>
        <div class="d-flex justify-content-between small border-bottom py-2">
          <span><?= e(fdate($m['fecha'])) ?> · <?= $m['tipo'] === 'ingreso' ? 'Ingreso' : 'Egreso' ?></span>
          <b class="<?= $m['tipo'] === 'ingreso' ? 'text-success' : 'text-danger' ?>"><?= $m['tipo'] === 'ingreso' ? '+' : '−' ?><?= e(clp($m['monto'])) ?></b>
        </div>
      <?php endforeach; ?>
      <a class="btn btn-sm btn-outline-secondary mt-3" href="<?= e(url('tesoreria')) ?>">Ver tesorería</a>
    </div></section>
  </div>
</div>
<?php endif; ?>
