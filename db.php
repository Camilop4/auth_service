<?php
    //<> db.php: Conexion a la base de datos

    $host = 'localhost';
    $db = 'auth_service';
    $user = 'root';
    $pass = '';

    try {
        //code...
        $pdo = new PDO("mysql:host=$host; dbname=$db", $user, $pass);
        //Estalecer el modo error de PDO a execpcion
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (\Throwable $th) {
        //throw $th;
        die("Error al conectar a la base de datos: " . $e->getMessage());
    }
?>