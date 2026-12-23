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
            ON task_category.idCategory = category.idCategory";

$conditions = [];
$values = [];

if (!empty($_GET["category"])) {
    $conditions[] = "task.idTask IN (
        SELECT idTask
        FROM task_category
        WHERE idCategory = ?
    )";
    $values[] = $_GET["category"];
}

if (!empty($_GET["status"])) {
    $conditions[] = "task.idStatus = ?";
    $values[] = $_GET["status"];
}

if (!empty($_GET["priority"])) {
    $conditions[] = "task.idPriority = ?";
    $values[] = $_GET["priority"];
}

if (!empty($_GET["date"])) {
    $conditions[] = "task.dueDate = ?";
    $values[] = $_GET["date"];
}

if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY task.idTask";

$stmt = $pdo->prepare($sql);
$stmt->execute($values);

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
