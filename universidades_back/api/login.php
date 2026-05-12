<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Content-Type: application/json");

require_once __DIR__ . '/../controllers/UsuarioController.php';

$usuarioController = new UsuarioController();

$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo == 'POST'){
    $datos = json_decode(file_get_contents('php://input'));

    $usuarioController->iniciarSesion($datos->username, $datos->password_hash);
}

?>