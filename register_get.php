<?php
    //register.php: Maneja el registro de nuevos usuarios

    //Incluir el archivo de conexion a la base de datos
    require 'db.php';

    //verifivcar si la solicitud es de tipo post
    if ($_SERVER['REQUEST_METHOD'] == 'POST' || $_SERVER['REQUEST_METHOD'] == 'GET') {

        //Usar $_REQUEST para capturar los datos enviados ya sea por POST o GET
        $username = isset($_REQUEST['username']) ? $_REQUEST['username'] : null;
        $password = isset($_REQUEST['password']) ? password_hash($_REQUEST['password'], PASSWORD_DEFAULT) : null;
        
        
        if ($username && $password) {
            
            try {
                //Prepara la consulta SQL para insertar un nuevo usuario en la base de datos
                $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
                $stmt ->bindParam(':username', $username);
                $stmt ->bindParam(':password', $password);
                //Ejecutar la consulta
                $stmt ->execute();
                //Responder con un mensaje de exito en formato JSON
                echo json_encode(["error" => "Registro exitoso"]);
            } catch (PDOException $e) {
                //Si ocurre un error, responder con un mensaje de error en formato JSON
                echo json_encode(["error"=> "Error al registrar el ususario: " , $e->getMessage()]);
            }
        } else {
            //Responder con un mensaje de error si faltan campos obligatorios
            echo json_encode(["error" => "Faltan campos obligatorios"]);
        }
    } else {
        //Responder con un mensaje de error si el metodo de solicitud no es POST
        echo json_encode(["error" => "Metodo de solicitud no permitido"]);
    }
?>