<?php
$esEdicion = $modo === 'editar';
$accion = $esEdicion ? url($modulo, 'editar', ['id' => $id]) : url($modulo, 'crear');
$tipoInput = ['rut' => 'text', 'texto' => 'text', 'email' => 'email', 'telefono' => 'tel', 'fecha' => 'date', 'entero' => 'number'];
?>
<div class="row justify-content-center"><div class="col-12 col-lg-8 col-xl-7">
  <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= e(url($modulo)) ?>"><?= e($d['plural']) ?></a></li><li class="breadcrumb-item active"><?= e($titulo) ?></li></ol></nav>
  <h1 class="h4 mb-3"><?= e($titulo) ?></h1>

  <?php if (!empty($errores['_general'])): ?><div class="alert alert-danger"><?= e($errores['_general']) ?></div><?php endif; ?>
  <?php if ($errores && empty($errores['_general'])): ?><div class="alert alert-danger py-2">Revisa los campos marcados en rojo.</div><?php endif; ?>

  <form class="card card-body shadow-sm" method="post" action="<?= e($accion) ?>" enctype="multipart/form-data" novalidate>
    <?= Csrf::field() ?>
    <div class="row g-3">
    <?php foreach ($d['campos'] as $k => $c):
        $val = (string)($datos[$k] ?? '');
        $inv = isset($errores[$k]) ? ' is-invalid' : '';
        $ro = $esEdicion && !empty($c['solo_crear']);
        $req = empty($c['opcional']) && $c['tipo'] !== 'bool' && $c['tipo'] !== 'imagen';
    ?>
      <div class="col-12 col-md-<?= (int)($c['col'] ?? 6) ?>">
        <label class="form-label" for="<?= e($k) ?>"><?= e($c['label']) ?><?= $req ? '' : ' <span class="text-secondary small">(opcional)</span>' ?></label>
        <?php if ($c['tipo'] === 'imagen'): ?>
          <?php if ($val !== ''): ?><div class="mb-2"><img src="<?= e(base_url() . '/' . $val) ?>" alt="Imagen actual" class="rounded border" style="max-height:120px;max-width:100%"></div><?php endif; ?>
          <input class="form-control<?= $inv ?>" type="file" id="<?= e($k) ?>" name="<?= e($k) ?>" accept="image/jpeg,image/png,image/webp">
        <?php elseif ($c['tipo'] === 'select' || $c['tipo'] === 'bool'):
            $ops = $c['tipo'] === 'bool' ? ['1' => 'Sí', '0' => 'No'] : $c['opciones']; ?>
          <select class="form-select<?= $inv ?>" id="<?= e($k) ?>" name="<?= e($k) ?>" <?= $req ? 'required' : '' ?>>
            <?php if ($c['tipo'] === 'select'): ?><option value="">Elige…</option><?php endif; ?>
            <?php foreach ($ops as $ov => $ol): ?><option value="<?= e($ov) ?>" <?= $val === (string)$ov ? 'selected' : '' ?>><?= e($ol) ?></option><?php endforeach; ?>
          </select>
        <?php else: ?>
          <input class="form-control<?= $inv ?>" type="<?= e($tipoInput[$c['tipo']] ?? 'text') ?>" id="<?= e($k) ?>" name="<?= e($k) ?>"
                 value="<?= e($val) ?>" <?= isset($c['max']) && in_array($c['tipo'], ['texto','email'], true) ? 'maxlength="' . (int)$c['max'] . '"' : '' ?>
                 <?= $c['tipo'] === 'entero' ? 'min="' . (int)($c['min'] ?? 0) . '"' . (isset($c['max']) ? ' max="' . (int)$c['max'] . '"' : '') : '' ?>
                 <?= $c['tipo'] === 'fecha' ? ((isset($c['min']) ? 'min="' . e($c['min']) . '" ' : '') . (($c['max'] ?? 'hoy') === 'hoy' ? 'max="' . e(date('Y-m-d')) . '"' : (isset($c['max']) ? 'max="' . e($c['max']) . '"' : ''))) : '' ?>
                 placeholder="<?= e($c['ejemplo'] ?? '') ?>" <?= $ro ? 'readonly' : '' ?> <?= $req ? 'required' : '' ?>>
        <?php endif; ?>
        <?php if (isset($errores[$k])): ?><div class="invalid-feedback d-block"><?= e($errores[$k]) ?></div><?php endif; ?>
        <?php if ($ro): ?><div class="form-text">Esta clave no se puede cambiar.</div><?php endif; ?>
        <?php if (!empty($c['ayuda'])): ?><div class="form-text"><?= e($c['ayuda']) ?></div><?php endif; ?>
      </div>
    <?php endforeach; ?>
    </div>
    <div class="d-flex gap-2 mt-4">
      <button class="btn btn-brand" type="submit"><?= $esEdicion ? 'Guardar cambios' : 'Guardar' ?></button>
      <a class="btn btn-outline-secondary" href="<?= e(url($modulo)) ?>">Cancelar</a>
    </div>
  </form>
</div></div>
