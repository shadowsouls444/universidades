<?php

require_once __DIR__ . '/../models/Descarga_pdf.php';

class Descarga_pdfController {

    private $model;

    public function __construct() {
        $this->model = new Descarga_pdf();
    }

    public function crearPDF($user_id, $pais, $archivoBase64){

        try {
            $session_id = session_id();

            $fecha = date('Ymd_His');
            $nombreArchivo = $session_id . "_" . $fecha . ".pdf";

            $ruta_archivo = __DIR__ . '/../pdfs/' . $nombreArchivo;

            $archivoDecodificado = base64_decode($archivoBase64);
            file_put_contents($ruta_archivo, $archivoDecodificado);

            $urlAcceso = "http://localhost/universidades_back/pdfs/" . $nombreArchivo;

            $this->model->createPDF($user_id, $pais, $urlAcceso);

            http_response_code(201);
            echo json_encode(["Mensaje" => "Registro exitoso"]);

        } catch(Exception $e) {
            http_response_code(500);
            echo json_encode([ "Error" => "Error interno" ]);
        }

    }

    public function obtenerPDFs($user_id){

        try {
            $pdfs = $this->model->getAllPDF($user_id);

            http_response_code(200);
            echo json_encode($pdfs);

        } catch(Exception $e) {
            http_response_code(500);
            echo json_encode([ "Error" => "Error interno" ]);
        }

    }

}

?>