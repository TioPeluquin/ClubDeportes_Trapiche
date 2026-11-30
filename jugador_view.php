<?php
// Esta vista solo funciona si la abre el controlador (que carga $jugadores).
// Si alguien la abre directo, lo mandamos al controlador.
if (!isset($jugadores)) {
    header('Location: controlador.php?action=listar');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Jugadores</title>
</head>
<body>

    <h1>Lista de Jugadores</h1>

    <a href="controlador.php?action=agregar">
        Agregar jugador
    </a>
    <br><br>

    <table border="1">
        <tr>
            <th>RUT</th>
            <th>Nombre</th>
            <th>Fecha de nacimiento</th>
            <th>Contrato</th>
            <th>Posición</th>
            <th>Localidad</th>
            <th>Altura</th>
            <th>Peso</th>
            <th>Número de teléfono</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($jugadores as $jugador): ?>
        <tr>
            <td><?php echo htmlspecialchars($jugador['rut_jugador']); ?></td>
            <td><?php echo htmlspecialchars($jugador['nombre_jugador']); ?></td>
            <td><?php echo htmlspecialchars($jugador['fecha_nacimiento']); ?></td>
            <td><?php echo htmlspecialchars($jugador['contrato']); ?></td>
            <td><?php echo htmlspecialchars($jugador['posicion']); ?></td>
            <td><?php echo htmlspecialchars($jugador['localidad']); ?></td>
            <td><?php echo htmlspecialchars($jugador['altura']); ?></td>
            <td><?php echo htmlspecialchars($jugador['peso']); ?></td>
            <!-- ?? '' evita un aviso de PHP cuando el teléfono está vacío (NULL) -->
            <td><?php echo htmlspecialchars($jugador['n_telefono'] ?? ''); ?></td>
            <td>
                <!-- UPDATE: lleva el RUT en la URL -->
                <a href="controlador.php?action=editar&rut=<?php echo urlencode($jugador['rut_jugador']); ?>">
                    Editar
                </a>

                <!-- DELETE: formulario POST con confirmación -->
                <form action="controlador.php?action=eliminar" method="POST" style="display:inline"
                      onsubmit="return confirm('¿Seguro que quieres eliminar a este jugador?');">
                    <input type="hidden" name="rut_jugador"
                           value="<?php echo htmlspecialchars($jugador['rut_jugador']); ?>">
                    <input type="submit" value="Eliminar">
                </form>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

</body>
</html>
