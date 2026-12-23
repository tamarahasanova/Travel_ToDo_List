<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $label = $_POST["label"];
    $description = $_POST["description"];
    $createdDate = $_POST["createdDate"];
    $dueDate = $_POST["dueDate"];
    $idPriority = $_POST["priority"];
    $idCategories = $_POST["category"];
    $idCompanion = $_POST["companion"];

    $idStatus = 1;

    try {

        $pdo->beginTransaction();

        $sql = "INSERT INTO task
                (label, description, createdDate, dueDate, idPriority, idStatus, idCompanion)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $label,
            $description,
            $createdDate,
            $dueDate,
            $idPriority,
            $idStatus,
            $idCompanion
        ]);

        $idTask = $pdo->lastInsertId();

        foreach ($idCategories as $idCategory) {

            $sql = "INSERT INTO task_category (idTask, idCategory)
                    VALUES (?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $idTask,
                $idCategory
            ]);
        }

        $pdo->commit();

        // Return to the task form instead of showing a plain PHP response page.
        header("Location: index.html?added=1");
        exit;

    } catch (PDOException $e) {

        $pdo->rollBack();

        echo "Error: " . $e->getMessage();
    }
}

?>
