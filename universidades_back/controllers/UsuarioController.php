<?php

require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {

    private $model;

    public function __construct() {
        $this->model = new Usuario();
    }

    public function crearUsuario($username, $password_hash){

        try {

            $usuario = $this->model->getUsuarioByUsername($username);

            if($usuario){
                http_response_code(400);
                echo json_encode(["Mensaje" => "El username ingresado ya existe"]);

                return;
            }

            $this->model->createUsuario($username, $password_hash);

            http_response_code(201);
            echo json_encode(["Mensaje" => "Registro exitoso"]);

        } catch(Exception $e) {
            http_response_code(500);
            echo json_encode([ "Error" => "Error interno" ]);
        }

    }

    public function iniciarSesion($username, $password_hash){

        try {
            $usuario = $this->model->loginUsuario($username, $password_hash);

            if(!$usuario){
                http_response_code(401);
                echo json_encode(["Mensaje" => "Credenciales incorrectos"]);

                return;
            }

            if(password_verify($password_hash, $usuario['password_hash'])){

                session_start();

                $_SESSION['user_id'] = $usuario['id']; 

                http_response_code(200);
                echo json_encode(["Mensaje" => "Login exitoso"]);

            } else {

                http_response_code(401);
                echo json_encode(["Mensaje" => "Credenciales incorrectas"]);

            }

        } catch(Exception $e) {
            http_response_code(500);
            echo json_encode([ "Error" => "Error interno" ]);
        }

    }

}

?>