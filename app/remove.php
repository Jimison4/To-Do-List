<?php
session_start();

if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] !== $_SESSION["csrf_token"]) {
    header("HTTP/1.1 403 Forbidden");
    echo 0;
    exit();
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if(!$id){
    echo 0;
    exit();
} else {
    require "../db_conn.php";

    try {
        $stmt = $conn->prepare("DELETE FROM todos WHERE id=?");
        $res = $stmt->execute([$id]);

        if($res){
            echo 1;
        } else {
            echo 0;
        }
    } catch (PDOException $e) {
        error_log("Error deleting todo: " . $e->getMessage());
        echo 0;
    } finally {
        $conn = null;
    }
    exit();
}
