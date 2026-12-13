<div class="row justify-content-center"><div class="col-12 col-lg-7">
  <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= e(url('pagos')) ?>">Pago de sueldos</a></li><li class="breadcrumb-item active">Nuevo pago</li></ol></nav>
  <h1 class="h4 mb-3">Nuevo pago</h1>
  <?php if (!empty($errores['_general'])): ?><div class="alert alert-danger"><?= e($errores['_general']) ?></div><?php endif; ?>
  <form class="card card-body shadow-sm" method="post" action="<?= e(url('pagos', 'crear')) ?>" novalidate><?= Csrf::field() ?>
    <div class="row g-3">
      <div class="col-12"><label class="form-label" for="tipo">Se le paga a</label>
        <select class="form-select" id="tipo" name="tipo"><option value="jugador" <?= $datos['tipo'] === 'jugador' ? 'selected' : '' ?>>Un jugador (solo contrato «Pagado»)</option><option value="trabajador" <?= $datos['tipo'] === 'trabajador' ? 'selected' : '' ?>>Un trabajador</option></select></div>
      <div class="col-12"><label class="form-label" for="beneficiario">Beneficiario</label>
        <select class="form-select <?= isset($errores['beneficiario']) ? 'is-invalid' : '' ?>" id="beneficiario" name="beneficiario"><option value="">Elige…</option>
          <?php foreach ($jugadores as $j): ?><option data-t="jugador" value="<?= e($j['rut']) ?>" <?= $datos['beneficiario'] === $j['rut'] ? 'selected' : '' ?>><?= e($j['n']) ?></option><?php endforeach; ?>
          <?php foreach ($trabajadores as $j): ?><option data-t="trabajador" value="<?= e($j['rut']) ?>" <?= $datos['beneficiario'] === $j['rut'] ? 'selected' : '' ?>><?= e($j['n']) ?></option><?php endforeach; ?></select>
        <?php if (isset($errores['beneficiario'])): ?><div class="invalid-feedback"><?= e($errores['beneficiario']) ?></div><?php endif; ?></div>
      <div class="col-12 col-md-6"><label class="form-label" for="monto_total">Monto (CLP)</label>
        <input class="form-control <?= isset($errores['monto_total']) ? 'is-invalid' : '' ?>" type="number" min="1" id="monto_total" name="monto_total" value="<?= e($datos['monto_total']) ?>">
        <?php if (isset($errores['monto_total'])): ?><div class="invalid-feedback"><?= e($errores['monto_total']) ?></div><?php endif; ?></div>
      <div class="col-12 col-md-6"><label class="form-label" for="fecha">Fecha</label>
        <input class="form-control <?= isset($errores['fecha']) ? 'is-invalid' : '' ?>" type="date" id="fecha" name="fecha" max="<?= e(date('Y-m-d')) ?>" value="<?= e($datos['fecha']) ?>">
        <?php if (isset($errores['fecha'])): ?><div class="invalid-feedback"><?= e($errores['fecha']) ?></div><?php endif; ?></div>
    </div>
    <div class="form-text mt-3">Se crea como <b>pendiente</b>. Al pagarlo, la base de datos registra el egreso en tesorería y no permite que el saldo quede negativo ni pagar dos veces el mismo mes.</div>
    <div class="d-flex gap-2 mt-4"><button class="btn btn-brand">Guardar</button><a class="btn btn-outline-secondary" href="<?= e(url('pagos')) ?>">Cancelar</a></div>
  </form>
</div></div>
<?php $scripts = <<<'JS'
<script>
(function(){var t=document.getElementById('tipo'),b=document.getElementById('beneficiario');
function f(){Array.prototype.forEach.call(b.options,function(o){if(!o.dataset.t)return;var s=o.dataset.t===t.value;o.hidden=!s;o.disabled=!s;if(!s&&o.selected)b.value='';});}
t.addEventListener('change',f);f();})();
</script>
JS;
