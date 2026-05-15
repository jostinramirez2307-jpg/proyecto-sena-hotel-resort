<?php

class Conexion {

    private $con;
    private $sql;
    private $resultado;
    private $filasAfectadas;

    public function conectar() {
        $host = 'localhost';
        $bd   = 'hotel_reservas';
        $user = 'root';
        $pass = '';
        $this->con = new mysqli($host, $user, $pass, $bd);
        if ($this->con->connect_error) {
            die('No se pudo conectar a la base de datos: ' . $this->con->connect_error);
        }

        $this->con->set_charset('utf8mb4');
    }

    public function desconectar() {
        if ($this->con) {
            $this->con->close();
        }
    }

    public function query($sql) {
        $this->sql            = $sql;
        $this->resultado      = $this->con->query($sql);
        $this->filasAfectadas = $this->con->affected_rows;
    }

    public function queryPreparada($sql, $tipos, $params) {
        $stmt = $this->con->prepare($sql);
        if (!$stmt) {
            die('Error al preparar la consulta: ' . $this->con->error);
        }

        if (!empty($params)) {
            $stmt->bind_param($tipos, ...$params);
        }

        $stmt->execute();
        $this->filasAfectadas = $stmt->affected_rows;

        $result = $stmt->get_result();
        if ($result !== false) {
            $filas = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $filas;
        }

        $stmt->close();
        return [];
    }

    public function getResult() {
        return $this->resultado;
    }

    public function getFilasAfectadas() {
        return $this->filasAfectadas;
    }
}
?>
