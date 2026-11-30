<?php
// Esta página solo funciona si la abre el controlador (que carga $jugador).
// Si alguien la abre directo, lo mandamos a la lista.
if (!isset($jugador)) {
    header('Location: controlador.php?action=listar');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Jugador</title>
</head>
<body>
    <h1>Editar Jugador</h1>
    <!-- Igual que crear_jugador.php, pero con los datos cargados ($jugador viene del controlador)
         y envía a la acción actualizar -->
    <form action="controlador.php?action=actualizar" method="POST">

        <!-- El RUT es la clave primaria: se muestra pero no se puede cambiar -->
        <label for="rut_jugador">RUT:</label>
        <input type="text" id="rut_jugador" name="rut_jugador"
               value="<?php echo htmlspecialchars($jugador['rut_jugador']); ?>" readonly><br>

        <label for="nombre_jugador">Nombre:</label>
        <input type="text" id="nombre_jugador" name="nombre_jugador" maxlength="50"
               value="<?php echo htmlspecialchars($jugador['nombre_jugador']); ?>" required><br>

        <label for="fecha_nacimiento">Fecha de nacimiento:</label>
        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento"
               value="<?php echo htmlspecialchars($jugador['fecha_nacimiento']); ?>" required><br>

        <label for="localidad">Localidad:</label>
        <input type="text" id="localidad" name="localidad" maxlength="15"
               value="<?php echo htmlspecialchars($jugador['localidad']); ?>" required><br>

        <label for="posicion">Posición:</label>
        <input type="text" id="posicion" name="posicion" maxlength="20"
               value="<?php echo htmlspecialchars($jugador['posicion']); ?>" required><br>

        <label for="altura">Altura (m):</label>
        <input type="number" id="altura" name="altura" step="0.01" min="1" max="2.5"
               value="<?php echo htmlspecialchars($jugador['altura']); ?>" required><br>

        <label for="peso">Peso (kg):</label>
        <input type="number" id="peso" name="peso" step="0.1" min="30" max="200"
               value="<?php echo htmlspecialchars($jugador['peso']); ?>" required><br>

        <label for="n_telefono">Número de teléfono:</label>
        <input type="text" id="n_telefono" name="n_telefono" maxlength="15"
               value="<?php echo htmlspecialchars($jugador['n_telefono'] ?? ''); ?>" required><br>

        <p>
            <label>Tipo Contrato</label><br/>

            <!-- "checked" marca la opción que el jugador ya tiene guardada -->
            <input type="radio" id="contrato_pagado" name="contrato" value="Pagado" required
                <?php if ($jugador['contrato'] == 'Pagado') echo 'checked'; ?>/>
            <label for="contrato_pagado">Pagado</label>

            <input type="radio" id="contrato_nopagado" name="contrato" value="No pagado"
                <?php if ($jugador['contrato'] == 'No pagado') echo 'checked'; ?>/>
            <label for="contrato_nopagado">No pagado</label>

            <input type="radio" id="contrato_invitado" name="contrato" value="Invitado"
                <?php if ($jugador['contrato'] == 'Invitado') echo 'checked'; ?>/>
            <label for="contrato_invitado">Invitado</label>
        </p>

        <input type="submit" value="Guardar cambios">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
</body>
</html>
