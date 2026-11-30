<?php
class Jugador_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        // nombre BD y credenciales (cambiar si su usuario/pass es distinto)
        $this->conexion = new PDO(
            "mysql:host=localhost;dbname=cd_trapiche;charset=utf8mb4",
            "root",
            ""
        );
        // Si hay un error SQL, se lanza una excepción (así podemos mostrar un mensaje)
        $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    // ===================== READ (todos) =====================
    public function getJugadores() {
        // Obtiene todos los jugadores de la base de datos
        $query = "SELECT * FROM jugadores ORDER BY nombre_jugador";

        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    // ===================== READ (uno) =====================
    public function getJugador($rutJugador) {
        // Obtiene UN jugador por su RUT (se usa para llenar el formulario de editar)
        $query = "SELECT * FROM jugadores WHERE rut_jugador = ?";

        $statement = $this->conexion->prepare($query);
        $statement->execute([$rutJugador]);
        return $statement->fetch(PDO::FETCH_ASSOC); // devuelve false si no existe
    }

    // ===================== CREATE =====================
    public function insertJugadores($rutJugador, $nombreJugador, $fechaNacimiento, $contrato, $posicion, $localidad, $altura, $peso, $nTelefono) {

        // Consulta para insertar un jugador
        $query = "INSERT INTO jugadores
                  (rut_jugador, nombre_jugador, fecha_nacimiento, contrato,
                   posicion, localidad, altura, peso, n_telefono)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        // Prepara la consulta
        $statement = $this->conexion->prepare($query);

        // Ejecuta la consulta con los 9 valores
        $result = $statement->execute([
            $rutJugador,
            $nombreJugador,
            $fechaNacimiento,
            $contrato,
            $posicion,
            $localidad,
            $altura,
            $peso,
            $nTelefono
        ]);

        return $result;
    }

    // ===================== UPDATE =====================
    public function updateJugador($rutJugador, $nombreJugador, $fechaNacimiento, $contrato, $posicion, $localidad, $altura, $peso, $nTelefono) {

        // El RUT es la clave primaria: NO se modifica, se usa en el WHERE
        $query = "UPDATE jugadores
                  SET nombre_jugador = ?,
                      fecha_nacimiento = ?,
                      contrato = ?,
                      posicion = ?,
                      localidad = ?,
                      altura = ?,
                      peso = ?,
                      n_telefono = ?
                  WHERE rut_jugador = ?";

        $statement = $this->conexion->prepare($query);

        // El orden debe coincidir con los ? de la consulta (el RUT va al final)
        $result = $statement->execute([
            $nombreJugador,
            $fechaNacimiento,
            $contrato,
            $posicion,
            $localidad,
            $altura,
            $peso,
            $nTelefono,
            $rutJugador
        ]);

        return $result;
    }

    // ===================== DELETE =====================
    public function deleteJugador($rutJugador) {
        $query = "DELETE FROM jugadores WHERE rut_jugador = ?";

        $statement = $this->conexion->prepare($query);
        $statement->execute([$rutJugador]);

        // rowCount() = cuántas filas se borraron (0 si el RUT no existía)
        return $statement->rowCount() > 0;
    }
}
?>
