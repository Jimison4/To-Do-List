<?php
session_start();

if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] !== $_SESSION["csrf_token"]) {
    header("HTTP/1.1 403 Forbidden");
    die("Échec de la validation CSRF.");
}

if(isset($_POST["title"])){
    require "../db_conn.php";

    $title = trim($_POST["title"]);

    if(empty($title) || mb_strlen($title) > 255){
        header("Location: ../index.php?mess=error");
        exit();
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO todos(title) VALUES(?)");
            $res = $stmt->execute([$title]);

            if($res){
                header("Location: ../index.php?mess=success");
            } else {
                header("Location: ../index.php");
            }
        } catch (PDOException $e) {
            error_log("Error inserting todo: " . $e->getMessage());
            header("Location: ../index.php?mess=error");
        } finally {
            $conn = null;
        }
        exit();
    }
} else {
    header("Location: ../index.php?mess=error");
    exit();
}
