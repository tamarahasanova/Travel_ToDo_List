<?php

require_once "db.php";

$sql = "SELECT
            task.idTask,
            task.label,
            task.description,
            task.createdDate,
            task.dueDate,
            task.idPriority,
            priority.priorityName,
            task.idStatus,
            status.statusName,
            task.idCompanion,
            companion.companionName,
            category.idCategory,
            category.categoryName
        FROM task
        INNER JOIN priority
            ON task.idPriority = priority.idPriority
        INNER JOIN status
            ON task.idStatus = status.idStatus
        INNER JOIN companion
            ON task.idCompanion = companion.idCompanion
        LEFT JOIN task_category
            ON task.idTask = task_category.idTask
        LEFT JOIN category
            ON task_category.idCategory = category.idCategory
        ORDER BY task.idTask";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$tasks = [];

foreach ($rows as $row) {

    $id = $row["idTask"];

    if (!isset($tasks[$id])) {

        $tasks[$id] = [
            "idTask" => $row["idTask"],
            "label" => $row["label"],
            "description" => $row["description"],
            "createdDate" => $row["createdDate"],
            "dueDate" => $row["dueDate"],
            "idPriority" => $row["idPriority"],
            "priorityName" => $row["priorityName"],
            "idStatus" => $row["idStatus"],
            "statusName" => $row["statusName"],
            "idCompanion" => $row["idCompanion"],
            "companionName" => $row["companionName"],
            "categories" => []
        ];
    }

    if ($row["idCategory"] !== null) {

        $tasks[$id]["categories"][] = [
            "idCategory" => $row["idCategory"],
            "categoryName" => $row["categoryName"]
        ];
    }
}

header("Content-Type: application/json");

echo json_encode(array_values($tasks));

?>
