<?php $puedeCrear = Auth::can('ventas', 'crear'); $puedeEliminar = Auth::can('ventas', 'eliminar');
$link = fn(int $p) => url('ventas', 'index', array_filter(['q' => $q, 'p' => $p > 1 ? $p : null], fn($x) => $x !== '' && $x !== null)); ?>
<div class="d-flex justify-content-between align-items-center mb-3 gap-2">
  <div><h1 class="h4 mb-0">Ventas</h1><div class="small text-secondary"><?= (int)$total ?> en total</div></div>
  <?php if ($puedeCrear): ?><a class="btn btn-brand" href="<?= e(url('ventas', 'crear')) ?>">+ Nueva venta</a><?php endif; ?>
</div>
<form class="row g-2 mb-3" method="get" action="<?= e(base_url() . '/index.php') ?>">
  <input type="hidden" name="c" value="ventas">
  <div class="col"><input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Buscar por cliente, vendedor o N° de venta…"></div>
  <div class="col-auto"><button class="btn btn-outline-secondary">Buscar</button></div>
</form>
<?php if (!$filas): ?><div class="card"><div class="card-body text-center text-secondary py-5">No hay ventas que coincidan.</div></div><?php else: ?>
<div class="card d-none d-md-block"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
  <thead class="table-light"><tr><th>N°</th><th>Fecha</th><th>Cliente</th><th>Vendedor</th><th class="text-end">Unidades</th><th class="text-end">Total</th><th class="text-end">Acciones</th></tr></thead><tbody>
  <?php foreach ($filas as $f): ?><tr>
    <td class="fw-semibold">#<?= (int)$f['id_venta'] ?></td><td><?= e(fdate($f['fecha'])) ?></td><td><?= e($f['cliente']) ?></td><td><?= e($f['vendedor']) ?></td>
    <td class="text-end"><?= (int)$f['unidades'] ?></td><td class="text-end fw-semibold"><?= e(clp($f['total'])) ?></td>
    <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="<?= e(url('ventas', 'ver', ['id' => $f['id_venta']])) ?>">Ver detalle</a>
      <?php if ($puedeEliminar): ?><button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#modalAnular" data-id="<?= (int)$f['id_venta'] ?>">Anular</button><?php endif; ?></td>
  </tr><?php endforeach; ?></tbody></table></div></div>
<div class="d-md-none"><?php foreach ($filas as $f): ?>
  <div class="card card-jugador mb-2"><div class="card-body">
    <div class="d-flex justify-content-between"><div class="fw-semibold">Venta #<?= (int)$f['id_venta'] ?></div><div class="fw-semibold"><?= e(clp($f['total'])) ?></div></div>
    <div class="small text-secondary"><?= e(fdate($f['fecha'])) ?> · <?= (int)$f['unidades'] ?> unid.</div>
    <div class="mt-1"><?= e($f['cliente']) ?></div><div class="small text-secondary">Vendedor: <?= e($f['vendedor']) ?></div>
    <div class="d-flex gap-2 mt-3"><a class="btn btn-sm btn-outline-secondary flex-fill" href="<?= e(url('ventas', 'ver', ['id' => $f['id_venta']])) ?>">Ver detalle</a>
    <?php if ($puedeEliminar): ?><button class="btn btn-sm btn-outline-danger flex-fill" type="button" data-bs-toggle="modal" data-bs-target="#modalAnular" data-id="<?= (int)$f['id_venta'] ?>">Anular</button><?php endif; ?></div>
  </div></div><?php endforeach; ?></div>
<?php if ($paginas > 1): ?><nav class="mt-3"><ul class="pagination justify-content-center flex-wrap mb-0">
  <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($link($pagina - 1)) ?>">«</a></li>
  <?php for ($i = 1; $i <= $paginas; $i++): ?><li class="page-item <?= $i === $pagina ? 'active' : '' ?>"><a class="page-link" href="<?= e($link($i)) ?>"><?= $i ?></a></li><?php endfor; ?>
  <li class="page-item <?= $pagina >= $paginas ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($link($pagina + 1)) ?>">»</a></li></ul></nav><?php endif; endif; ?>
<?php if ($puedeEliminar): ?>
<div class="modal fade" id="modalAnular" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="<?= e(url('ventas', 'eliminar')) ?>">
  <?= Csrf::field() ?><input type="hidden" name="id" id="anId">
  <div class="modal-header"><h2 class="modal-title h5">¿Anular la venta?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
  <div class="modal-body">Se devolverá el stock a los productos y se retirará el ingreso de la tesorería. No se puede deshacer.</div>
  <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-danger">Anular venta</button></div>
</form></div></div>
<?php $scripts = '<script>document.getElementById("modalAnular").addEventListener("show.bs.modal",function(e){document.getElementById("anId").value=e.relatedTarget.getAttribute("data-id");});</script>'; endif; ?>
