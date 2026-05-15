<?php

class User {

    public function validateUser($data) {
        $con = new Conexion();
        $con->conectar();
        $rows = $con->queryPreparada(
            "SELECT id FROM usuarios WHERE email = ?",
            's',
            [$data['email']]
        );
        $con->desconectar();
        return count($rows) > 0 ? 1 : 0;
    }

    public function validateDocument($data) {
        $con = new Conexion();
        $con->conectar();
        $rows = $con->queryPreparada(
            "SELECT id FROM usuarios WHERE document_number = ?",
            's',
            [$data['document_number']]
        );
        $con->desconectar();
        return count($rows) > 0;
    }

    public function registerUser($data) {
        $con = new Conexion();
        $con->conectar();
        $sql = "INSERT INTO usuarios
                    (document_type_id, document_number, name, last_name, phone, email, password, role_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, 2)";
        $con->queryPreparada($sql, 'issssss', [
            $data['document_type_id'],
            $data['document_number'],
            $data['name'],
            $data['last_name'],
            $data['phone'],
            $data['email'],
            $data['password'],
        ]);
        $filas = $con->getFilasAfectadas();
        $con->desconectar();
        return $filas;
    }

    public function loginUser($email, $password) {
        $con = new Conexion();
        $con->conectar();
        $rows = $con->queryPreparada(
            "SELECT * FROM usuarios WHERE email = ?",
            's',
            [$email]
        );
        $con->desconectar();

        if (!empty($rows)) {
            $user = $rows[0];
            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }
        return null;
    }
}
?>
