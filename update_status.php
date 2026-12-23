<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $idTask = $_POST["idTask"];
    $idStatus = $_POST["idStatus"];

    $sql = "UPDATE task
            SET idStatus = ?
            WHERE idTask = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $idStatus,
        $idTask
    ]);

    echo "Status updated successfully!";
}

?>
