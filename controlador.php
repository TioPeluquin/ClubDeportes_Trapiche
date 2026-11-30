<?php
require_once 'modelo.php';

class Jugador_controller {
    private $model;

    // Campos que debe traer el formulario (crear y editar)
    private $campos = [
        'rut_jugador',
        'nombre_jugador',
        'fecha_nacimiento',
        'contrato',
        'posicion',
        'localidad',
        'altura',
        'peso',
        'n_telefono'
    ];

    public function __construct() {
        $this->model = new Jugador_model();
    }

    // Revisa que lleguen datos por POST y que no falte ningún campo.
    // Devuelve true si todo está bien.
    private function validarFormulario() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->mensaje("Debes enviar el formulario.");
            return false;
        }

        foreach ($this->campos as $campo) {
            if (!isset($_POST[$campo]) || trim($_POST[$campo]) === '') {
                $this->mensaje("Falta completar: " . htmlspecialchars($campo));
                return false;
            }
        }
        return true;
    }

    // Muestra un mensaje y un enlace para volver a la lista
    private function mensaje($texto) {
        echo "<p>" . $texto . "</p>";
        echo '<a href="controlador.php?action=listar">Volver a la lista</a>';
    }

    // ===================== READ =====================
    public function cargarJugadores() {
        // Obtener todos los jugadores de la base de datos
        $jugadores = $this->model->getJugadores();

        // Mostrar los jugadores en la vista
        include 'jugador_view.php';
    }

    // ===================== CREATE =====================
    public function mostrarFormulario() {
        // Muestra el formulario vacío
        include 'crear_jugador.php';
    }

    public function agregarJugador() {
        if (!$this->validarFormulario()) {
            return;
        }

        try {
            $this->model->insertJugadores(
                trim($_POST['rut_jugador']),
                trim($_POST['nombre_jugador']),
                $_POST['fecha_nacimiento'],
                $_POST['contrato'],
                trim($_POST['posicion']),
                trim($_POST['localidad']),
                $_POST['altura'],
                $_POST['peso'],
                trim($_POST['n_telefono'])
            );
            $this->mensaje("Jugador agregado correctamente");

        } catch (PDOException $e) {
            // 23000 = se repite la clave primaria (RUT ya registrado)
            if ($e->getCode() == 23000) {
                $this->mensaje("Error: ya existe un jugador con ese RUT");
            } else {
                $this->mensaje("Error al agregar el jugador: " . htmlspecialchars($e->getMessage()));
            }
        }
    }

    // ===================== UPDATE =====================
    public function mostrarFormularioEditar() {
        // El RUT llega por la URL: controlador.php?action=editar&rut=...
        if (!isset($_GET['rut'])) {
            $this->mensaje("No se indicó el jugador a editar.");
            return;
        }

        // Busca el jugador para rellenar el formulario
        $jugador = $this->model->getJugador($_GET['rut']);

        if (!$jugador) {
            $this->mensaje("El jugador no existe.");
            return;
        }

        include 'editar_jugador.php';
    }

    public function actualizarJugador() {
        if (!$this->validarFormulario()) {
            return;
        }

        try {
            $this->model->updateJugador(
                $_POST['rut_jugador'],
                trim($_POST['nombre_jugador']),
                $_POST['fecha_nacimiento'],
                $_POST['contrato'],
                trim($_POST['posicion']),
                trim($_POST['localidad']),
                $_POST['altura'],
                $_POST['peso'],
                trim($_POST['n_telefono'])
            );
            $this->mensaje("Jugador actualizado correctamente");

        } catch (PDOException $e) {
            $this->mensaje("Error al actualizar el jugador: " . htmlspecialchars($e->getMessage()));
        }
    }

    // ===================== DELETE =====================
    public function eliminarJugador() {
        // Se elimina por POST (desde el botón de la tabla)
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['rut_jugador'])) {
            $this->mensaje("Solicitud no válida.");
            return;
        }

        try {
            if ($this->model->deleteJugador($_POST['rut_jugador'])) {
                $this->mensaje("Jugador eliminado correctamente");
            } else {
                $this->mensaje("El jugador no existe.");
            }

        } catch (PDOException $e) {
            // 23000 = el jugador tiene registros relacionados (asistencias, pagos)
            if ($e->getCode() == 23000) {
                $this->mensaje("No se puede eliminar: el jugador tiene asistencias o pagos registrados.");
            } else {
                $this->mensaje("Error al eliminar el jugador: " . htmlspecialchars($e->getMessage()));
            }
        }
    }
}

// Crear controlador
$jugadorController = new Jugador_controller();

// Acción pedida en la URL (si no viene, se lista)
$action = isset($_GET['action']) ? $_GET['action'] : 'listar';

switch ($action) {
    case 'listar':      // READ
        $jugadorController->cargarJugadores();
        break;

    case 'agregar':     // CREATE: muestra formulario
        $jugadorController->mostrarFormulario();
        break;

    case 'insertar':    // CREATE: guarda
        $jugadorController->agregarJugador();
        break;

    case 'editar':      // UPDATE: muestra formulario con datos
        $jugadorController->mostrarFormularioEditar();
        break;

    case 'actualizar':  // UPDATE: guarda cambios
        $jugadorController->actualizarJugador();
        break;

    case 'eliminar':    // DELETE
        $jugadorController->eliminarJugador();
        break;

    default:
        echo "Acción no disponible";
        break;
}
?>
