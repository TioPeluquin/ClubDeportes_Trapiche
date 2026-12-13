<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= e(url('jugadores')) ?>">Jugadores</a></li><li class="breadcrumb-item active"><?= e($j['nombre_jugador']) ?></li></ol></nav>
<div class="row g-3">
  <div class="col-lg-6"><div class="card h-100"><div class="card-body">
    <div class="d-flex justify-content-between"><div><h1 class="h4 mb-0"><?= e($j['nombre_jugador']) ?></h1><div class="text-secondary"><?= e($j['rut_jugador']) ?></div></div><span class="pill align-self-start"><?= e($j['contrato']) ?></span></div>
    <dl class="row mt-3 mb-0">
      <dt class="col-5 text-secondary fw-normal">Posición</dt><dd class="col-7"><?= e($j['posicion']) ?></dd>
      <dt class="col-5 text-secondary fw-normal">Localidad</dt><dd class="col-7"><?= e($j['localidad']) ?></dd>
      <dt class="col-5 text-secondary fw-normal">Nacimiento</dt><dd class="col-7"><?= e(fdate($j['fecha_nacimiento'])) ?></dd>
      <dt class="col-5 text-secondary fw-normal">Teléfono</dt><dd class="col-7"><?= e($j['n_telefono']) ?></dd>
      <dt class="col-5 text-secondary fw-normal">Altura / Peso</dt><dd class="col-7"><?= number_format((float)$j['altura'], 2, ',', '') ?> m · <?= number_format((float)$j['peso'], 1, ',', '') ?> kg</dd>
    </dl>
    <?php if (Auth::can('jugadores', 'editar')): ?><a class="btn btn-outline-secondary mt-3" href="<?= e(url('jugadores', 'editar', ['id' => $j['rut_jugador']])) ?>">Editar</a><?php endif; ?>
  </div></div></div>

  <div class="col-lg-6"><div class="card h-100"><div class="card-body">
    <h2 class="h6">Asistencia a partidos</h2>
    <?php $pc = (float)($asistencia['porcentaje'] ?? 0); ?>
    <div class="display-6 fw-bold"><?= number_format($pc, 1, ',', '') ?>%</div>
    <div class="progress mb-2" style="height:10px"><div class="progress-bar bg-success" style="width:<?= e((string)$pc) ?>%"></div></div>
    <div class="small text-secondary"><?= (int)($asistencia['partidos_asistidos'] ?? 0) ?> de <?= (int)($asistencia['partidos_jugados'] ?? 0) ?> partidos jugados</div>
  </div></div></div>

  <?php if ($pagos !== null): ?>
  <div class="col-12"><div class="card"><div class="card-body">
    <h2 class="h6">Pagos de sueldo</h2>
    <?php if (!$pagos): ?><div class="text-secondary small">Sin pagos registrados.</div><?php else: ?>
    <div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead><tr><th>Fecha</th><th>Estado</th><th class="text-end">Monto</th></tr></thead><tbody>
      <?php foreach ($pagos as $p): ?><tr><td><?= e(fdate($p['fecha'])) ?></td><td><?= e($p['estado']) ?></td><td class="text-end"><?= e(clp($p['monto_total'])) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <?php endif; ?>
  </div></div></div>
  <?php endif; ?>
</div>
