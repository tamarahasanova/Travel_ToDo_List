<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $idTask = $_POST["idTask"];
    $label = $_POST["label"];
    $description = $_POST["description"];
    $createdDate = $_POST["createdDate"];
    $dueDate = $_POST["dueDate"];
    $idPriority = $_POST["priority"];
    $idCompanion = $_POST["companion"];
    $idCategories = $_POST["category"];

    try {

        $pdo->beginTransaction();

        $sql = "UPDATE task
                SET label = ?, description = ?, createdDate = ?,
                    dueDate = ?, idPriority = ?, idCompanion = ?
                WHERE idTask = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $label,
            $description,
            $createdDate,
            $dueDate,
            $idPriority,
            $idCompanion,
            $idTask
        ]);

        $sql = "DELETE FROM task_category
                WHERE idTask = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idTask]);

        foreach ($idCategories as $idCategory) {

            $sql = "INSERT INTO task_category (idTask, idCategory)
                    VALUES (?, ?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idTask, $idCategory]);
        }

        $pdo->commit();

        echo "Task updated successfully!";

    } catch (PDOException $e) {

        $pdo->rollBack();

        echo "Error: " . $e->getMessage();
    }
}

?>
