<?php
    //login.php: Maneja el inicio de sesion de usuarios

    require 'db.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        # code...
        $username = $_POST['username'];
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
        $stmt-> bindParam(':username', $username);
        $stmt-> execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
        # code...
        echo json_encode(["message" => "Autentificacion existosa"]);
        } else {
            echo json_encode(["error" => "Error en la autenticacion"]);
        }
    } else {
        http_response_code(405);
        echo json_encode(["error" => "Metodo de solicitud no permitido"]);
    }
    
?>