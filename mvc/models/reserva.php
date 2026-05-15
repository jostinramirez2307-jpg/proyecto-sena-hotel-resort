<?php

class Reserva {

    public function getReservasByUser($user_id) {
        $con = new Conexion();
        $con->conectar();
        $sql = "SELECT r.*, ro.number AS habitacion, ro.floor AS piso,
                       t.nombre AS tipo_habitacion, t.precio_base
                FROM reservas r
                JOIN rooms ro          ON r.habitacion_id = ro.id
                JOIN tipos_habitacion t ON ro.type_room_id = t.id
                WHERE r.user_id = ?
                ORDER BY r.created_at DESC";
        $reservas = $con->queryPreparada($sql, 'i', [$user_id]);
        $con->desconectar();
        return $reservas;
    }

    public function getReservaById($id) {
        $con = new Conexion();
        $con->conectar();
        $sql = "SELECT r.*, ro.number AS habitacion, ro.floor AS piso,
                       ro.type_room_id, t.nombre AS tipo_habitacion, t.precio_base
                FROM reservas r
                JOIN rooms ro          ON r.habitacion_id = ro.id
                JOIN tipos_habitacion t ON ro.type_room_id = t.id
                WHERE r.id = ?";
        $rows = $con->queryPreparada($sql, 'i', [$id]);
        $con->desconectar();
        return $rows[0] ?? null;
    }

    public function verificarDisponibilidad($habitacion_id, $fecha_entrada, $fecha_salida, $excluir_reserva_id = null) {
        $con = new Conexion();
        $con->conectar();
        $sql = "SELECT COUNT(*) as total FROM reservas
                WHERE habitacion_id = ?
                AND fecha_entrada < ?
                AND fecha_salida > ?";
        $params = [(int) $habitacion_id, $fecha_salida, $fecha_entrada];
        if ($excluir_reserva_id) {
            $sql .= " AND id != ?";
            $params[] = (int) $excluir_reserva_id;
        }
        $rows = $con->queryPreparada($sql, 'iss' . ($excluir_reserva_id ? 'i' : ''), $params);
        $con->desconectar();
        return ($rows[0]['total'] ?? 0) === 0;
    }

    public function getAllReservas() {
        $con = new Conexion();
        $con->conectar();
        $sql = "SELECT r.*, ro.number AS habitacion, ro.floor AS piso,
                       t.nombre AS tipo_habitacion, t.precio_base,
                       u.name, u.last_name, u.email
                FROM reservas r
                JOIN rooms ro          ON r.habitacion_id = ro.id
                JOIN tipos_habitacion t ON ro.type_room_id = t.id
                JOIN usuarios u         ON r.user_id = u.id
                ORDER BY r.created_at DESC";
        $reservas = $con->queryPreparada($sql, '', []);
        $con->desconectar();
        return $reservas;
    }

    public function getEstadisticas() {
        $con = new Conexion();
        $con->conectar();
        $sql = "SELECT
                    COUNT(*) as total_reservas,
                    COUNT(DISTINCT user_id) as total_clientes,
                    SUM(precio) as total_ingresos
                FROM reservas";
        $rows = $con->queryPreparada($sql, '', []);
        $con->desconectar();
        return $rows[0] ?? ['total_reservas' => 0, 'total_clientes' => 0, 'total_ingresos' => 0];
    }

    public function createReserva($data) {
        $con = new Conexion();
        $con->conectar();
        $sql = "INSERT INTO reservas
                    (user_id, habitacion_id, fecha_entrada, fecha_salida,
                     numero_personas, comida, servicios_adicionales, precio, metodo_pago)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $params = [
            (int)    $data['user_id'],
            (int)    $data['habitacion_id'],
                     $data['fecha_entrada'],
                     $data['fecha_salida'],
            (int)    $data['numero_personas'],
                     $data['comida'],
                     $data['servicios_adicionales'],
            (string) $data['precio'],
                     $data['metodo_pago'],
        ];

        $con->queryPreparada($sql, 'iississss', $params);
        $filas = $con->getFilasAfectadas();
        $con->desconectar();
        return $filas;
    }

    public function updateReserva($data) {
        $con = new Conexion();
        $con->conectar();
        $sql = "UPDATE reservas SET
                    habitacion_id         = ?,
                    fecha_entrada         = ?,
                    fecha_salida          = ?,
                    numero_personas       = ?,
                    comida                = ?,
                    servicios_adicionales = ?,
                    precio                = ?,
                    metodo_pago           = ?
                WHERE id = ?";
        $params = [
            (int)    $data['habitacion_id'],
                     $data['fecha_entrada'],
                     $data['fecha_salida'],
            (int)    $data['numero_personas'],
                     $data['comida'],
                     $data['servicios_adicionales'],
            (string) $data['precio'],
                     $data['metodo_pago'],
            (int)    $data['id'],
        ];

        $con->queryPreparada($sql, 'isssisssi', $params);
        $filas = $con->getFilasAfectadas();
        $con->desconectar();
        return $filas;
    }

    public function deleteReserva($id) {
        $con = new Conexion();
        $con->conectar();
        $con->queryPreparada("DELETE FROM reservas WHERE id = ?", 'i', [$id]);
        $filas = $con->getFilasAfectadas();
        $con->desconectar();
        return $filas;
    }

    public function getTiposHabitacion() {
        $con = new Conexion();
        $con->conectar();
        $con->query("SELECT * FROM tipos_habitacion ORDER BY precio_base ASC");
        $res   = $con->getResult();
        $tipos = $res->fetch_all(MYSQLI_ASSOC);
        $con->desconectar();
        return $tipos;
    }

    public function getRoomsByType($type_room_id) {
        $con = new Conexion();
        $con->conectar();
        $sql = "SELECT ro.id, ro.number, ro.floor, t.nombre AS tipo, t.precio_base
                FROM rooms ro
                JOIN tipos_habitacion t ON ro.type_room_id = t.id
                WHERE ro.type_room_id = ? AND ro.status = 'active'
                ORDER BY ro.floor ASC, ro.number ASC";
        $rows = $con->queryPreparada($sql, 'i', [(int) $type_room_id]);
        $con->desconectar();
        return $rows;
    }

    public function getHabitaciones() {
        $con = new Conexion();
        $con->conectar();
        $con->query("SELECT ro.id, ro.number, ro.floor, t.nombre AS tipo, t.precio_base
                     FROM rooms ro
                     JOIN tipos_habitacion t ON ro.type_room_id = t.id
                     WHERE ro.status = 'active'
                     ORDER BY ro.floor ASC, ro.number ASC");
        $res  = $con->getResult();
        $habs = $res->fetch_all(MYSQLI_ASSOC);
        $con->desconectar();
        return $habs;
    }

    public function getUsuarioById($user_id) {
        $con = new Conexion();
        $con->conectar();
        $sql = "SELECT u.*, d.nombre AS tipo_documento
                FROM usuarios u
                LEFT JOIN documentos d ON u.document_type_id = d.id
                WHERE u.id = ?";
        $rows = $con->queryPreparada($sql, 'i', [$user_id]);
        $con->desconectar();
        return $rows[0] ?? null;
    }
}
?>
