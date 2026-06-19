<?php

$sName = "localhost";
$uName = "root";
$pass = "";
$db_name = "to_do_list";

try {
    $conn = new PDO("mysql:host=$sName;dbname=$db_name;charset=utf8mb4",
                    $uName, $pass);    
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    // Enregistrement erreur dans logs système
    error_log("Database connection failure: " . $e->getMessage());
    die("Une erreur de connexion est survenue. Veuillez réessayer plus tard.");
}
