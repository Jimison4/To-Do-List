<?php
session_start();

if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] !== $_SESSION["csrf_token"]) {
    header("HTTP/1.1 403 Forbidden");
    echo "error";
    exit();
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if(!$id){
    echo "error";
    exit();
} else {
    require "../db_conn.php";

    try {
        $stmt = $conn->prepare("SELECT id, checked FROM todos WHERE id=?");
        $stmt->execute([$id]);
        $todo = $stmt->fetch();

        if ($todo) {
            $uId = $todo["id"];
            $checked = $todo["checked"];
            $uChecked = $checked ? 0 : 1;

            // Mise à jour de l'état avec une requête préparée
            $updateStmt = $conn->prepare("UPDATE todos SET checked=? WHERE id=?");
            $res = $updateStmt->execute([$uChecked, $uId]);

            if($res){
                echo $checked; 
            } else {
                echo "error";
            }
        } else {
            echo "error";
        }
    } catch (PDOException $e) {
        error_log("Error updating todo state: " . $e->getMessage());
        echo "error";
    } finally {
        $conn = null;
    }
    exit();
}
