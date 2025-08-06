<?php
    //register.php: Maneja el registro de nuevos usuarios

    //Incluir el archivo de conexion a la base de datos
    require 'db.php';

    //verifivcar si la solicitud es de tipo post
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        //Depuracion: Imprmir el contenido de $_POST para verificar los datos recibidos
        var_dump($_POST);

        //Verificar si los campos 'username' y 'password' estan presentes en la solicitud POST
        if (isset($_POST['username']) && isset($_POST['password'])) {
            //Capturar los valores de username y password desde la solicitud POST
            $username = $_POST['username'];
            //hashear la contraseña para almacenarla de manera segura en la base de datos
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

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
