<div class="row justify-content-center"><div class="col-12 col-lg-9">
  <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= e(url('ventas')) ?>">Ventas</a></li><li class="breadcrumb-item active">Nueva venta</li></ol></nav>
  <h1 class="h4 mb-3">Nueva venta</h1>
  <?php if (!empty($errores['_general'])): ?><div class="alert alert-danger"><?= e($errores['_general']) ?></div><?php endif; ?>
  <?php if ($errores && empty($errores['_general'])): ?><div class="alert alert-danger py-2">Revisa los campos marcados.</div><?php endif; ?>
  <form class="card card-body shadow-sm" method="post" action="<?= e(url('ventas', 'crear')) ?>" id="formVenta" novalidate>
    <?= Csrf::field() ?>
    <div class="row g-3">
      <div class="col-12 col-md-6"><label class="form-label" for="rut_cliente">Cliente</label>
        <select class="form-select <?= isset($errores['rut_cliente']) ? 'is-invalid' : '' ?>" name="rut_cliente" id="rut_cliente"><option value="">Elige…</option>
        <?php foreach ($clientes as $c): ?><option value="<?= e($c['rut_cliente']) ?>" <?= $datos['rut_cliente'] === $c['rut_cliente'] ? 'selected' : '' ?>><?= e($c['n']) ?> (<?= e($c['rut_cliente']) ?>)</option><?php endforeach; ?></select>
        <?php if (isset($errores['rut_cliente'])): ?><div class="invalid-feedback"><?= e($errores['rut_cliente']) ?></div><?php endif; ?></div>
      <div class="col-12 col-md-6"><label class="form-label" for="rut_trabajador">Vendedor</label>
        <select class="form-select <?= isset($errores['rut_trabajador']) ? 'is-invalid' : '' ?>" name="rut_trabajador" id="rut_trabajador" data-planilla="<?= e(url('planilla', 'index', ['tipo' => 'trabajadores'])) ?>"><option value="">Elige…</option>
        <?php foreach ($vendedores as $c): ?><option value="<?= e($c['rut_trabajador']) ?>" data-fechas="<?= e((string)$c['fechas']) ?>" <?= $datos['rut_trabajador'] === $c['rut_trabajador'] ? 'selected' : '' ?>><?= e($c['n']) ?></option><?php endforeach; ?></select>
        <?php if (isset($errores['rut_trabajador'])): ?><div class="invalid-feedback"><?= e($errores['rut_trabajador']) ?></div><?php endif; ?>
        <div class="form-text" id="ayudaVendedor">Solo aparecen vendedores con asistencia registrada ese día.</div></div>
      <div class="col-12 col-md-4"><label class="form-label" for="fecha">Fecha</label>
        <input class="form-control <?= isset($errores['fecha']) ? 'is-invalid' : '' ?>" type="date" id="fecha" name="fecha" max="<?= e(date('Y-m-d')) ?>" value="<?= e($datos['fecha']) ?>">
        <?php if (isset($errores['fecha'])): ?><div class="invalid-feedback"><?= e($errores['fecha']) ?></div><?php endif; ?></div>
    </div>
    <hr class="my-4">
    <div class="d-flex justify-content-between align-items-center mb-2"><h2 class="h6 mb-0">Productos</h2><button class="btn btn-sm btn-outline-secondary" type="button" id="addFila">+ Agregar producto</button></div>
    <?php if (isset($errores['items'])): ?><div class="text-danger small mb-2"><?= e($errores['items']) ?></div><?php endif; ?>
    <div id="filas">
      <?php foreach ($filas as $f): ?>
      <div class="row g-2 align-items-center mb-2 fila">
        <div class="col-8 col-md-7"><select class="form-select sel" name="id_producto[]"><option value="">Producto…</option>
          <?php foreach ($productos as $p): ?><option value="<?= (int)$p['id_producto'] ?>" data-precio="<?= (int)$p['precio'] ?>" data-stock="<?= (int)$p['stock'] ?>" <?= (string)$f['id_producto'] === (string)$p['id_producto'] ? 'selected' : '' ?>><?= e($p['nombre']) ?> · <?= e(clp($p['precio'])) ?> · stock <?= (int)$p['stock'] ?></option><?php endforeach; ?></select></div>
        <div class="col-4 col-md-2"><input class="form-control qty" type="number" name="cantidad[]" min="1" max="1000" value="<?= e($f['cantidad']) ?>" aria-label="Cantidad"></div>
        <div class="col-8 col-md-2 text-md-end fw-semibold sub">$0</div>
        <div class="col-4 col-md-1 text-end"><button class="btn btn-sm btn-outline-danger quitar" type="button" aria-label="Quitar">×</button></div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="d-flex justify-content-between fs-5 fw-bold border-top pt-3 mt-2"><span>Total estimado</span><span id="total">$0</span></div>
    <div class="form-text">El total oficial, el precio y el stock los calcula la base de datos al guardar.</div>
    <div class="d-flex gap-2 mt-4"><button class="btn btn-brand" type="submit">Registrar venta</button><a class="btn btn-outline-secondary" href="<?= e(url('ventas')) ?>">Cancelar</a></div>
  </form>
</div></div>
<?php $scripts = <<<'JS'
<script>
(function () {
  var selV = document.getElementById('rut_trabajador'), fecha = document.getElementById('fecha'), ayuda = document.getElementById('ayudaVendedor');
  var opcionesV = Array.prototype.slice.call(selV.options).slice(1);
  var urlPlanilla = selV.dataset.planilla;
  function filtrarVendedores() {
    var f = fecha.value, actual = selV.value, hay = 0;
    opcionesV.forEach(function (o) { if (o.parentNode) o.parentNode.removeChild(o); });
    opcionesV.forEach(function (o) {
      if ((o.dataset.fechas || '').split(',').indexOf(f) !== -1) { selV.appendChild(o); hay++; }
    });
    selV.value = Array.prototype.some.call(selV.options, function (o) { return o.value === actual; }) ? actual : '';
    ayuda.innerHTML = hay ? 'Vendedores con asistencia registrada el ' + f.split('-').reverse().join('-') + '.'
      : 'Nadie tiene asistencia de Venta el ' + (f ? f.split('-').reverse().join('-') : 'día elegido') + '. <a href="' + urlPlanilla + '">Registrar asistencia</a> en la planilla.';
  }
  fecha.addEventListener('change', filtrarVendedores); filtrarVendedores();
  var cont = document.getElementById('filas');
  var fmt = function (n) { return '$' + n.toLocaleString('es-CL'); };
  function recalcular() {
    var total = 0;
    cont.querySelectorAll('.fila').forEach(function (f) {
      var o = f.querySelector('.sel').selectedOptions[0], q = parseInt(f.querySelector('.qty').value, 10) || 0;
      var s = o && o.dataset.precio ? parseInt(o.dataset.precio, 10) * q : 0;
      f.querySelector('.sub').textContent = fmt(s); total += s;
    });
    document.getElementById('total').textContent = fmt(total);
  }
  document.getElementById('addFila').addEventListener('click', function () {
    var n = cont.querySelector('.fila').cloneNode(true);
    n.querySelector('.sel').value = ''; n.querySelector('.qty').value = 1; cont.appendChild(n); recalcular();
  });
  cont.addEventListener('click', function (e) {
    if (e.target.classList.contains('quitar') && cont.querySelectorAll('.fila').length > 1) { e.target.closest('.fila').remove(); recalcular(); }
  });
  cont.addEventListener('input', recalcular); cont.addEventListener('change', recalcular);
  recalcular();
})();
</script>
JS;
