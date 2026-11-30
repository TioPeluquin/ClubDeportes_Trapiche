<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Jugadores</title>
</head>
<body>
    <h1>Agregar Jugadores</h1>
    <!-- se declara que la accion se vincula con el controlador, con la accion insertar -->
    <form action="controlador.php?action=insertar" method="POST">
        <label for="rut_jugador">RUT:</label>
        <input type="text" id="rut_jugador" name="rut_jugador" maxlength="10" placeholder="12345678-9" required><br>

        <label for="nombre_jugador">Nombre:</label>
        <input type="text" id="nombre_jugador" name="nombre_jugador" maxlength="50" required><br>

        <label for="fecha_nacimiento">Fecha de nacimiento:</label>
        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required><br>

        <label for="localidad">Localidad:</label>
        <input type="text" id="localidad" name="localidad" maxlength="15" required><br>

        <label for="posicion">Posición:</label>
        <input type="text" id="posicion" name="posicion" maxlength="20" required><br>

        <label for="altura">Altura (m):</label>
        <input type="number" id="altura" name="altura" step="0.01" min="1" max="2.5" placeholder="1.78" required><br>

        <label for="peso">Peso (kg):</label>
        <input type="number" id="peso" name="peso" step="0.1" min="30" max="200" required><br>

        <label for="n_telefono">Número de teléfono:</label>
        <input type="text" id="n_telefono" name="n_telefono" maxlength="15" placeholder="+56912345678" required><br>

        <p>
            <label>Tipo Contrato</label><br/>

            <input type="radio" id="contrato_pagado" name="contrato" value="Pagado" required/>
            <label for="contrato_pagado">Pagado</label>

            <input type="radio" id="contrato_nopagado" name="contrato" value="No pagado"/>
            <label for="contrato_nopagado">No pagado</label>

            <input type="radio" id="contrato_invitado" name="contrato" value="Invitado"/>
            <label for="contrato_invitado">Invitado</label>
        </p>

        <input type="submit" value="Guardar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
</body>
</html>
