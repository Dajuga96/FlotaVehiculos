<?php

session_start();

require_once 'autoload.php';

$gestorVehiculo = new GestorPDO();
$vehiculoController = new VehiculoController($gestorVehiculo);
$authController = new AuthController($gestorVehiculo);

$authController->verificarCookie();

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

    case 'login':
        $authController->login();
        break;

    case 'registro':
        $authController->registro();
        break;

    case 'logout':
        $authController->logout();
        break;

    default:
        $vehiculoController->listar();
        break;
}
?>
