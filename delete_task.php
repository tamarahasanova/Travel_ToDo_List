<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $idTask = $_POST["idTask"];

    try {

        $pdo->beginTransaction();

        $sql = "DELETE FROM task_category WHERE idTask = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idTask]);

        $sql = "DELETE FROM task WHERE idTask = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idTask]);

        if ($stmt->rowCount() > 0) {
            $pdo->commit();
            echo "Task deleted successfully!";
        } else {
            $pdo->rollBack();
            echo "Task not found.";
        }

    } catch (PDOException $e) {
        $pdo->rollBack();
        echo "Error: " . $e->getMessage();
    }
}

?>
