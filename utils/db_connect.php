<?php

    try {
        $dsn = "mysql:host=localhost;dbname=evanbouvrais_comparoperator;charset=utf8mb4";
        $user = "root";
        $password = "";

        $db = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    } catch (\PDOException $error) {
        error_log('ComparOperator database connection failed: ' . $error->getMessage());
        http_response_code(503);
        exit('Service temporairement indisponible : connexion à la base de données impossible.');
    }

?>