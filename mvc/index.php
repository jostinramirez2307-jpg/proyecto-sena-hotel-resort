<?php
session_start();

require_once 'config/config.php';
require_once 'models/conexion.php';
require_once 'models/user.php';
require_once 'models/reserva.php';
require_once 'controllers/controllerBase.php';
require_once 'controllers/ReservaController.php';

$controller = new ControllerBase();
$accion     = $_GET['action'] ?? '';

switch ($accion) {

    case 'getFormRegisterUser':
        $controller->verPaginaInicio('views/html/auth/register.php');
        break;
    case 'registerUser':
        $controller->registerUser($_POST);
        break;
    case 'getFormLoginUser':
        $controller->index();
        break;
    case 'loginUser':
        $controller->loginUser($_POST);
        break;
    case 'logout':
        $controller->logout();
        break;

    case 'misReservas':
        $controller->misReservas();
        break;
    case 'createReserva':
        $controller->createReserva($_POST);
        break;
    case 'editReserva':
        $controller->editReserva($_GET['id']);
        break;
    case 'updateReserva':
        $controller->updateReserva($_POST);
        break;
    case 'deleteReserva':
        $controller->deleteReserva($_GET['id']);
        break;
    case 'getRoomsByType':
        $controller->getRoomsByType();
        break;

    case 'reporteReserva':
        $controller->reporteReserva($_GET['id']);
        break;
    case 'reportePDF':
        $controller->reportePDF();
        break;
    case 'reporteExcel':
        $controller->reporteExcel();
        break;
    case 'enviarEmail':
        $controller->enviarEmail($_GET['id']);
        break;

    case 'panelAdmin':
        $controller->panelAdmin();
        break;
    case 'adminDeleteReserva':
        $controller->adminDeleteReserva($_GET['id']);
        break;
    case 'adminReportePDF':
        $controller->adminReportePDF();
        break;
    case 'adminReporteExcel':
        $controller->adminReporteExcel();
        break;

    default:
        $controller->verPaginaInicio('views/html/home.php');
        break;
}
?>
