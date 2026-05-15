<?php

require_once __DIR__ . '/controllerBase.php';

class EmailController extends ControllerBase {

    public function enviarEmail($id) {
        $this->verificarAuth();

        $reserva = new Reserva();
        $data    = $reserva->getReservaById((int) $id);
        $usuario = $reserva->getUsuarioById((int) $_SESSION['user']['id']);

        if (!$data || (int)$data['user_id'] !== (int)$_SESSION['user']['id']) {
            $_SESSION['errors'] = 'No tienes permiso para esta reserva.';
            $this->redirect('misReservas');
        }

        $reserva_datos = $data;
        require_once dirname(__DIR__) . '/reportes/email.php';

        $this->redirect('misReservas');
    }

    private function redirect($action) {
        header('Location: ' . SITE_URL . 'index.php?action=' . $action);
        exit;
    }

    private function verificarAuth() {
        if (!isset($_SESSION['user'])) {
            $this->redirect('getFormLoginUser');
        }
    }
}
?>
