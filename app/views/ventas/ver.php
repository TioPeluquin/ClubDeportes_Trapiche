<div class="row justify-content-center"><div class="col-12 col-lg-8">
  <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= e(url('ventas')) ?>">Ventas</a></li><li class="breadcrumb-item active">Venta #<?= (int)$v['id_venta'] ?></li></ol></nav>
  <div class="card shadow-sm"><div class="card-body">
    <div class="d-flex justify-content-between flex-wrap gap-2"><h1 class="h4 mb-0">Venta #<?= (int)$v['id_venta'] ?></h1><div class="text-secondary"><?= e(fdate($v['fecha'])) ?></div></div>
    <dl class="row mt-3 mb-0"><dt class="col-4 col-md-3">Cliente</dt><dd class="col-8 col-md-9"><?= e($v['cliente']) ?> <span class="text-secondary small">(<?= e($v['rut_cliente']) ?>)</span></dd>
      <dt class="col-4 col-md-3">Vendedor</dt><dd class="col-8 col-md-9"><?= e($v['vendedor']) ?></dd></dl>
    <hr>
    <?php foreach ($items as $it): ?>
      <div class="d-flex align-items-center gap-3 py-2 border-bottom">
        <?php if ($it['imagen']): ?><img src="<?= e(base_url() . '/' . $it['imagen']) ?>" alt="" class="rounded" style="width:44px;height:44px;object-fit:cover">
        <?php else: ?><span class="d-inline-flex align-items-center justify-content-center rounded bg-light" style="width:44px;height:44px"><?= Icons::svg('productos', 22) ?></span><?php endif; ?>
        <div class="flex-grow-1"><div class="fw-semibold"><?= e($it['nombre']) ?></div><div class="small text-secondary"><?= (int)$it['cantidad'] ?> × <?= e(clp($it['precio_unitario'])) ?></div></div>
        <div class="fw-semibold"><?= e(clp($it['subtotal'])) ?></div>
      </div>
    <?php endforeach; ?>
    <?php $sub = array_sum(array_column($items, 'subtotal')); ?>
    <div class="d-flex justify-content-between pt-3"><span class="text-secondary">Subtotal</span><span><?= e(clp($sub)) ?></span></div>
    <?php if ((int)$v['total'] !== (int)$sub): ?><div class="d-flex justify-content-between"><span class="text-secondary">Otros cargos / ajustes</span><span><?= e(clp($v['total'] - $sub)) ?></span></div><?php endif; ?>
    <div class="d-flex justify-content-between fs-5 fw-bold pt-2"><span>Total</span><span><?= e(clp($v['total'])) ?></span></div>
  </div></div>
  <a class="btn btn-outline-secondary mt-3" href="<?= e(url('ventas')) ?>">← Volver</a>
</div></div>
