<?php

require_once __DIR__ . '/controllerBase.php';

class ExcelController extends ControllerBase {

    public function reporteExcel() {
        $this->verificarAuth();

        $reserva  = new Reserva();
        $reservas = $reserva->getReservasByUser((int) $_SESSION['user']['id']);
        $usuario  = $reserva->getUsuarioById((int) $_SESSION['user']['id']);

        require_once dirname(__DIR__) . '/reportes/excel.php';
    }

    public function adminReporteExcel() {
        $this->verificarAuth();
        $this->verificarAdmin();

        $reserva  = new Reserva();
        $reservas = $reserva->getAllReservas();
        $usuario  = ['name' => 'Administrador', 'last_name' => 'Hotel'];

        require_once dirname(__DIR__) . '/reportes/excel.php';
    }

    private function verificarAuth() {
        if (!isset($_SESSION['user'])) {
            $this->redirect('getFormLoginUser');
        }
    }

    private function verificarAdmin() {
        if ((int)$_SESSION['user']['role_id'] !== 1) {
            $_SESSION['errors'] = 'No tienes permisos de administrador.';
            $this->redirect('misReservas');
        }
    }

    private function redirect($action) {
        header('Location: ' . SITE_URL . 'index.php?action=' . $action);
        exit;
    }
}
?>
