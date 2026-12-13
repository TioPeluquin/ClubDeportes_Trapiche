<h1 class="h4 mb-3">Informes</h1>
<?php
$tabla = function (string $titulo, array $cols, array $filas, string $vacio = 'Sin datos.') { ?>
  <div class="card mb-4"><div class="card-header fw-semibold"><?= e($titulo) ?></div>
  <?php if (!$filas): ?><div class="card-body text-secondary"><?= e($vacio) ?></div><?php else: ?>
  <div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead class="table-light"><tr>
    <?php foreach ($cols as [$k, $l, $t]): ?><th class="<?= $t !== 'txt' ? 'text-end' : '' ?>"><?= e($l) ?></th><?php endforeach; ?></tr></thead><tbody>
    <?php foreach ($filas as $f): ?><tr><?php foreach ($cols as [$k, $l, $t]): $v = $f[$k] ?? '';
      echo '<td class="' . ($t !== 'txt' ? 'text-end' : '') . '">' . e($t === 'clp' ? clp($v) : ($t === 'fecha' ? fdate($v) : ($t === 'pct' ? $v . '%' : $v))) . '</td>'; endforeach; ?></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div>
<?php };
$tabla('Ventas por producto', [['nombre', 'Producto', 'txt'], ['unidades_vendidas', 'Unidades', 'n'], ['ingresos', 'Ingresos', 'clp'], ['stock', 'Stock', 'n']], $ventas);
$tabla('Productos con stock bajo', [['nombre', 'Producto', 'txt'], ['stock', 'Stock', 'n'], ['precio', 'Precio', 'clp']], $bajo, 'Ningún producto con stock bajo.');
$tabla('Ranking de donantes (top 10)', [['simpatizante', 'Simpatizante', 'txt'], ['donaciones', 'Donaciones', 'n'], ['monto_total', 'Monto total', 'clp']], $donantes);
$tabla('Asistencia de jugadores a partidos', [['nombre_jugador', 'Jugador', 'txt'], ['posicion', 'Posición', 'txt'], ['partidos_asistidos', 'Asistidos', 'n'], ['partidos_jugados', 'Partidos', 'n'], ['porcentaje', 'Asistencia', 'pct']], $asist);
?>
