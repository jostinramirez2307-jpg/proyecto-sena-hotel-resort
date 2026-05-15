<?php

class ControllerBase {

    public function index() {
        $errors  = $_SESSION['errors']  ?? [];
        $old     = $_SESSION['old']     ?? [];
        $success = $_SESSION['success'] ?? '';
        $this->limpiarSesion();
        include 'views/html/auth/login.php';
    }

    public function loginUser($datos) {
        $this->limpiarSesion();

        $email    = trim($datos['email']    ?? '');
        $password = trim($datos['password'] ?? '');

        if (empty($email) || empty($password)) {
            $this->redirigirConErrores(['general' => 'El email y la contrasena son obligatorios'], $datos, 'getFormLoginUser');
        }

        $user   = new User();
        $result = $user->loginUser($email, $password);

        if ($result) {
            $_SESSION['user'] = $result;

            if ((int)$result['role_id'] === 1) {
                $this->redirect('panelAdmin');
            } else {
                $this->redirect('misReservas');
            }
        } else {
            $this->redirigirConErrores(['general' => 'Email o contrasena incorrectos'], $datos, 'getFormLoginUser');
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect(SITE_URL);
    }

    public function registerUser($datos) {
        $this->limpiarSesion();

        $errores = $this->validarDatos($datos);
        if (!empty($errores)) {
            $this->redirigirConErrores($errores, $datos, 'getFormRegisterUser');
        }

        $user = new User();

        if ($user->validateUser($datos)) {
            $this->redirigirConErrores(['general' => 'Ya existe una cuenta con ese correo.'], $datos, 'getFormRegisterUser');
        }

        if ($user->validateDocument($datos)) {
            $this->redirigirConErrores(['general' => 'El numero de documento ya esta registrado.'], $datos, 'getFormRegisterUser');
        }

        $datos['password'] = password_hash($datos['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        $resultado         = $user->registerUser($datos);

        if ($resultado > 0) {

            require_once dirname(__DIR__) . '/reportes/email_bienvenida.php';

            $this->redirect('getFormLoginUser');
        } else {
            $this->redirigirConErrores(['general' => 'Hubo un problema al guardar. Intentalo de nuevo.'], $datos, 'getFormRegisterUser');
        }
    }

    public function validarDatos($datos) {
        $errores = [];
        $campos = [
            'document_type_id'  => 'Selecciona el tipo de documento',
            'document_number'   => 'El numero de documento es obligatorio',
            'name'              => 'El nombre es obligatorio',
            'last_name'         => 'El apellido es obligatorio',
            'phone'             => 'El telefono es obligatorio',
            'email'             => 'El email es obligatorio',
        ];

        foreach ($campos as $campo => $mensaje) {
            if (empty(trim($datos[$campo] ?? ''))) {
                $errores[$campo] = $mensaje;
            }
        }

        if (!empty($datos['email']) && !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            $errores['email'] = 'El formato del email no es valido';
        }

        $errores = array_merge($errores, $this->validarPassword($datos));
        return $errores;
    }

    private function validarPassword($datos) {
        $errores     = [];
        $pass        = $datos['password'] ?? '';
        $confirmar   = $datos['password_confirm'] ?? '';

        if (empty(trim($pass))) {
            $errores['password'] = 'La contrasena es obligatoria';
            return $errores;
        }

        $reglas = [
            strlen($pass) < 6                                               => 'minimo 6 caracteres',
            !preg_match('/[A-Z]/', $pass)                                   => 'al menos una mayuscula',
            !preg_match('/[a-z]/', $pass)                                   => 'al menos una minuscula',
            !preg_match('/[!@#$%^&*()\-_=+\[\]{};:\'",.<?>\\/\\\\|`~]/', $pass) => 'al menos un caracter especial',
            !preg_match('/(?:\D*\d){6}/', $pass)                            => 'minimo 6 numeros',
        ];

        $fallos = [];
        foreach ($reglas as $condicion => $mensaje) {
            if ($condicion) $fallos[] = $mensaje;
        }
        if (!empty($fallos)) {
            $errores['password'] = 'La contrasena necesita: ' . implode(', ', $fallos);
        }

        if (empty(trim($confirmar))) {
            $errores['password_confirm'] = 'Debes confirmar la contrasena';
        } elseif (empty($errores['password']) && $pass !== $confirmar) {
            $errores['password_confirm'] = 'Las contrasenas no coinciden';
        }

        return $errores;
    }

    private function validarFechas($entrada, $salida) {
        if (empty($entrada) || empty($salida)) {
            return 'Las fechas de entrada y salida son obligatorias.';
        }

        $hoy      = new DateTime('today');
        $fEntrada = DateTime::createFromFormat('Y-m-d', $entrada);
        $fSalida  = DateTime::createFromFormat('Y-m-d', $salida);

        if (!$fEntrada || !$fSalida) {
            return 'El formato de las fechas no es valido.';
        }
        if ($fEntrada < $hoy) {
            return 'La fecha de entrada no puede ser en el pasado.';
        }
        if ($fSalida < $hoy) {
            return 'La fecha de salida no puede ser en el pasado.';
        }
        if ($fSalida <= $fEntrada) {
            return 'La fecha de salida debe ser despues de la entrada.';
        }
        return null;
    }

    public function verPaginaInicio($pagina) {
        if (strpos($pagina, 'register.php') !== false) {
            $this->cargarTiposDocumento();
        }
        include_once $pagina;
    }

    private function cargarTiposDocumento() {
        $con = new Conexion();
        $con->conectar();
        $con->query("SELECT * FROM documentos");
        $res = $con->getResult();
        $_SESSION['documentTypes'] = $res->fetch_all(MYSQLI_ASSOC);
        $con->desconectar();
    }

    public function misReservas() {
        $this->verificarAuth();
        $reserva      = new Reserva();
        $tipos        = $reserva->getTiposHabitacion();
        $habitaciones = $reserva->getHabitaciones();
        $reservas     = $reserva->getReservasByUser($_SESSION['user']['id']);
        $success      = $_SESSION['success'] ?? '';
        $errors       = $_SESSION['errors']  ?? '';
        unset($_SESSION['success'], $_SESSION['errors']);
        include 'views/html/reservas/mis_reservas.php';
    }

    public function createReserva($datos) {
        $this->verificarAuth();

        $errorFecha = $this->validarFechas($datos['fecha_entrada'] ?? '', $datos['fecha_salida'] ?? '');
        if ($errorFecha) {
            $this->redirigirConErrores($errorFecha, null, 'misReservas');
        }

        $reserva = new Reserva();
        if (!$reserva->verificarDisponibilidad($datos['habitacion_id'], $datos['fecha_entrada'], $datos['fecha_salida'])) {
            $this->redirigirConErrores('La habitacion seleccionada no esta disponible en esas fechas.', null, 'misReservas');
        }

        $datos['servicios_adicionales'] = $this->procesarServicios($datos['servicios_adicionales'] ?? 'Ninguno');
        $datos['user_id'] = $_SESSION['user']['id'];

        $reserva->createReserva($datos);
        $_SESSION['success'] = 'Reserva creada exitosamente';
        $this->redirect('misReservas');
    }

    public function editReserva($id) {
        $this->verificarAuth();
        $reserva = new Reserva();
        $data    = $reserva->getReservaById($id);
        if (!$data) {
            $_SESSION['errors'] = 'Reserva no encontrada';
            $this->redirect('misReservas');
        }
        $tipos        = $reserva->getTiposHabitacion();
        $habitaciones = $reserva->getRoomsByType($data['type_room_id'] ?? 0);
        include 'views/html/reservas/editar_reserva.php';
    }

    public function updateReserva($datos) {
        $this->verificarAuth();

        $errorFecha = $this->validarFechas($datos['fecha_entrada'] ?? '', $datos['fecha_salida'] ?? '');
        if ($errorFecha) {
            $this->redirigirConErrores($errorFecha, null, 'editReserva&id=' . ($datos['id'] ?? ''));
        }

        $reserva = new Reserva();
        if (!$reserva->verificarDisponibilidad($datos['habitacion_id'], $datos['fecha_entrada'], $datos['fecha_salida'], $datos['id'])) {
            $this->redirigirConErrores('La habitacion seleccionada no esta disponible en esas fechas.', null, 'editReserva&id=' . ($datos['id'] ?? ''));
        }

        $datos['servicios_adicionales'] = $this->procesarServicios($datos['servicios_adicionales'] ?? 'Ninguno');
        $reserva->updateReserva($datos);
        $_SESSION['success'] = 'Reserva actualizada correctamente';
        $this->redirect('misReservas');
    }

    public function deleteReserva($id) {
        $this->verificarAuth();
        $reserva = new Reserva();
        $reserva->deleteReserva($id);
        $_SESSION['success'] = 'Reserva eliminada';
        $this->redirect('misReservas');
    }

    public function getRoomsByType() {
        header('Content-Type: application/json; charset=utf-8');
        $tipoId = isset($_GET['type_room_id']) ? (int) $_GET['type_room_id'] : 0;
        try {
            $reserva      = new Reserva();
            $habitaciones = $reserva->getRoomsByType($tipoId);
            echo json_encode(['ok' => true, 'data' => $habitaciones]);
        } catch (Exception $e) {
            echo json_encode(['ok' => false, 'message' => 'Error al consultar habitaciones', 'data' => []]);
        }
        exit;
    }

    public function reporteReserva($id) {
        $this->verificarAuth();
        $this->cargarPDF();

        $reserva = new Reserva();
        $data    = $reserva->getReservaById((int) $id);
        $usuario = $reserva->getUsuarioById((int) $_SESSION['user']['id']);

        if (!$data || (int)$data['user_id'] !== (int)$_SESSION['user']['id']) {
            $_SESSION['errors'] = 'No tienes permiso para ver ese comprobante.';
            $this->redirect('misReservas');
        }

        $this->generarYEnviarPDF($data, $usuario, 'comprobante_' . str_pad($id, 6, '0', STR_PAD_LEFT));
    }

    public function reportePDF() {
        $this->verificarAuth();
        $this->cargarPDF();

        $reserva  = new Reserva();
        $reservas = $reserva->getReservasByUser((int) $_SESSION['user']['id']);
        $usuario  = $reserva->getUsuarioById((int) $_SESSION['user']['id']);

        $this->generarReportePDF($reservas, $usuario, 'reporte_' . preg_replace('/\s+/', '_', ($usuario['name'] ?? 'usuario') . '_' . ($usuario['last_name'] ?? '')));
    }

    public function reporteExcel() {
        $this->verificarAuth();
        $reserva  = new Reserva();
        $reservas = $reserva->getReservasByUser((int) $_SESSION['user']['id']);
        $usuario  = $reserva->getUsuarioById((int) $_SESSION['user']['id']);

        require_once dirname(__DIR__) . '/reportes/excel.php';
    }

    public function enviarEmail($id) {
        $this->verificarAuth();
        $modeloReserva = new Reserva();
        $data          = $modeloReserva->getReservaById((int) $id);
        $usuario       = $modeloReserva->getUsuarioById((int) $_SESSION['user']['id']);

        if (!$data || (int)$data['user_id'] !== (int)$_SESSION['user']['id']) {
            $_SESSION['errors'] = 'No tienes permiso para esta reserva.';
            $this->redirect('misReservas');
        }

        $reserva = $data;
        require_once dirname(__DIR__) . '/reportes/email.php';
        $this->redirect('misReservas');
    }

    public function panelAdmin() {
        $this->verificarAuth();
        $this->verificarAdmin();

        $reserva = new Reserva();
        $reservas = $reserva->getAllReservas();
        $stats    = $reserva->getEstadisticas();
        $success  = $_SESSION['success'] ?? '';
        $errors   = $_SESSION['errors']  ?? '';
        unset($_SESSION['success'], $_SESSION['errors']);
        include 'views/html/admin/panel.php';
    }

    public function adminDeleteReserva($id) {
        $this->verificarAuth();
        $this->verificarAdmin();
        $reserva = new Reserva();
        $reserva->deleteReserva($id);
        $_SESSION['success'] = 'Reserva eliminada correctamente';
        $this->redirect('panelAdmin');
    }

    public function adminReportePDF() {
        $this->verificarAuth();
        $this->verificarAdmin();
        $this->cargarPDF();

        $reserva  = new Reserva();
        $reservas = $reserva->getAllReservas();
        $usuario  = ['name' => 'Administrador', 'last_name' => 'Hotel'];

        $this->generarReportePDF($reservas, $usuario, 'reporte_general');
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

    private function limpiarSesion() {
        unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['success'], $_SESSION['documentTypes']);
    }

    private function redirigirConErrores($errores, $datos = null, $accion = 'getFormLoginUser') {
        $_SESSION['errors'] = $errores;
        if ($datos) $_SESSION['old'] = $datos;
        $this->redirect($accion);
    }

    private function cargarPDF() {
        require_once dirname(__DIR__) . '/libs/HotelPDF.php';
    }

    private function generarYEnviarPDF($datos, $usuario, $nombreBase) {
        $pdf = new HotelPDF(SITE_NAME);
        $pdf->generarComprobanteReserva($datos, $usuario);
        $this->enviarPDF($pdf, $nombreBase . '_' . date('Ymd_His'));
    }

    private function generarReportePDF($reservas, $usuario, $nombreBase) {
        $pdf = new HotelPDF(SITE_NAME);
        $pdf->generarReporteReservas($reservas, $usuario);
        $this->enviarPDF($pdf, $nombreBase . '_' . date('Ymd_His'));
    }

    private function enviarPDF($pdf, $nombreArchivo) {
        $pdfStr       = $pdf->Output('S', '');
        $rutaReportes = dirname(__DIR__) . '/reportes/' . $nombreArchivo . '.pdf';
        @file_put_contents($rutaReportes, $pdfStr);

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $nombreArchivo . '.pdf"');
        header('Content-Length: ' . strlen($pdfStr));
        header('Cache-Control: private, max-age=0, must-revalidate');
        echo $pdfStr;
        exit;
    }

    private function procesarServicios($servicios) {
        if (is_array($servicios)) {
            return implode(', ', $servicios);
        }
        return $servicios ?: 'Ninguno';
    }
}
?>
