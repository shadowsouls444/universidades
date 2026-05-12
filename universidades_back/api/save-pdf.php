<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Content-Type: application/json");

require_once __DIR__ . '/../controllers/Descarga_pdfController.php';

$descarga_pdfController = new Descarga_pdfController();

$metodo = $_SERVER['REQUEST_METHOD'];

session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["Mensaje" => "Debes iniciar sesion"]);

    return;
}

$user_id = $_SESSION['user_id'];

if ($metodo == 'POST'){
    $datos = json_decode(file_get_contents('php://input'));

    $descarga_pdfController->crearPDF($user_id, $datos->pais, $datos->archivoBase64);
}

?>