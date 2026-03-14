<?php

require_once 'autoload.php';

$gestorVehiculo = new GestorPDO();
$vehiculoController = new VehiculoController($gestorVehiculo);


$accion = $_GET['accion'] ?? 'listar';

switch ($accion) {
    case 'listar':
        $vehiculoController->listar();
        break;

    case 'crear':
        $vehiculoController->crear();
        break;

    case 'editar':
        $vehiculoController->editar($_GET['id']);
        break;
    case 'eliminar':
        $vehiculoController->eliminar($_GET['id']);
        break;
    default:
        $vehiculoController->listar();
        break;
}
?>