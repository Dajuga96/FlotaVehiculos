<?php


class VehiculoController {
    private $gestorVehiculo;

    public function __construct($gestorVehiculo) {
        $this->gestorVehiculo = $gestorVehiculo;
        }

    public function listar() {
    $todos = $this->gestorVehiculo->listar();
        
    $tipo = $_GET['tipo'] ?? '';
    if ($tipo != '') {
        $todos = array_filter($todos, function($v) use ($tipo) {
        return get_class($v) == $tipo;
        });
        $todos = array_values($todos);
        }
        
        $vehiculos = $todos;
        require __DIR__ . '/../views/listar.php';
    }

    public function crear() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tipoVehiculo = $_POST['tipoVehiculo'];
        $marca = $_POST['marca'];
        $modelo = $_POST['modelo'];
        $matricula = $_POST['matricula'];
        $precioDia = $_POST['precioDia'];

        if ($tipoVehiculo == 'Coche') {
            $numPuertas = $_POST['numPuertas'];
            $tipoCombustible = $_POST ['tipoCombustible'];
            $vehiculo = new Coche(null, $marca, $modelo, $matricula, $precioDia, $numPuertas, $tipoCombustible);
        } elseif ($tipoVehiculo == 'Motocicleta') {
            $cilindrada = $_POST['cilindrada'];
            $incluyeCasco = isset($_POST['incluyeCasco']) ? true : false;
            $vehiculo = new Motocicleta(null, $marca, $modelo, $matricula, $precioDia, $cilindrada, $incluyeCasco);
        }

        $this->gestorVehiculo->agregarVehiculo($vehiculo);
        header('Location: index.php');
        exit();
        } else {
            require __DIR__ . '/../views/crear.php';
        }
    }

    public function editar($id) {
        $vehiculo = $this->gestorVehiculo->obtenerVehiculoId($id);
        if (!$vehiculo) {
            header('Location: index.php');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $vehiculo->setMarca($_POST['marca']);
            $vehiculo->setModelo($_POST['modelo']);
            $vehiculo->setMatricula($_POST['matricula']);
            $vehiculo->setPrecioDia($_POST['precioDia']);

            if ($vehiculo instanceof Coche) {
                $vehiculo->setNumPuertas($_POST['numPuertas']);
                $vehiculo->setTipoCombustible($_POST['tipoCombustible']);
            } elseif ($vehiculo instanceof Motocicleta) {
                $vehiculo->setCilindrada($_POST['cilindrada']);
                $vehiculo->setIncluyeCasco(isset($_POST['incluyeCasco']) ? true : false);
            }

            $this->gestorVehiculo->actualizarVehiculo($vehiculo);
            header('Location: index.php');
            exit();
        } else {
            require __DIR__ . '/../views/editar.php';
        }
    }

    public function eliminar($id) {
        $this->gestorVehiculo->eliminarVehiculo($id);
        header('Location: index.php');
        exit();
    }


}

?>