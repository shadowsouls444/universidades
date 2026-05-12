<?php

require_once __DIR__ . '/../db/db.php';

class Usuario {

    private $conexion;

    public function __construct(){
        $db = new DB();
        $this->conexion = $db->conectar(); 
    }

    public function createUsuario($username, $password_hash){
        $query = "INSERT INTO usuarios (username, password_hash) VALUES (:username, :password_hash)";
        $stmt = $this->conexion->prepare($query);

        $contraseña = password_hash($password_hash, PASSWORD_DEFAULT);

        $stmt->execute(['username'  => $username, 'password_hash' => $contraseña]);
    }

    public function loginUsuario($username, $password_hash){
        $query = "SELECT id, username, password_hash FROM usuarios WHERE username = :username";
        $stmt = $this->conexion->prepare($query);
        
        $stmt->execute(['username' => $username]);

        return $stmt->fetch();
        
    }

    public function getUsuarioByUsername($username){
        $query = "SELECT username FROM usuarios WHERE username = :username";

        $stmt = $this->conexion->prepare($query);
        $stmt->execute(['username'  => $username]);

        return $stmt->fetch();
    }

}

?>