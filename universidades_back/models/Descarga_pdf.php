<?php

require_once __DIR__ . '/../db/db.php';

class Descarga_pdf {

    private $conexion;

    public function __construct(){
        $db = new DB();
        $this->conexion = $db->conectar(); 
    }

    public function createPDF($user_id, $pais, $ruta_archivo){
        $query = "INSERT INTO descargas_pdf (user_id, pais, ruta_archivo, fecha) VALUES (:user_id, :pais, :ruta_archivo,  NOW())";
        $stmt = $this->conexion->prepare($query);

        $stmt->execute(['user_id' => $user_id, 'pais'  => $pais, 'ruta_archivo' => $ruta_archivo]);
    }

    public function getAllPDF($user_id){
        $query = "SELECT user_id, pais, ruta_archivo, pais FROM descargas_pdf WHERE user_id = :user_id";
        $stmt = $this->conexion->prepare($query);
        
        $stmt->execute(['user_id' => $user_id]);

        return $stmt->fetchAll();
        
    }

    public function getUsuarioByUsername($username){
        $query = "SELECT username FROM usuarios WHERE username = :username";

        $stmt = $this->conexion->prepare($query);
        $stmt->execute(['username'  => $username]);

        return $stmt->fetch();
    }

}

?>