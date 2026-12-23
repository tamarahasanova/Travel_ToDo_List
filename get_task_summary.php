<?php

require_once "db.php";

$totalSql = "SELECT COUNT(*) AS total FROM task";
$totalStmt = $pdo->prepare($totalSql);
$totalStmt->execute();
$total = $totalStmt->fetch(PDO::FETCH_ASSOC)["total"];

$statusSql = "SELECT
                  status.idStatus,
                  status.statusName,
                  COUNT(task.idTask) AS taskCount
              FROM status
              LEFT JOIN task
                  ON status.idStatus = task.idStatus
              GROUP BY status.idStatus, status.statusName
              ORDER BY status.idStatus";

$statusStmt = $pdo->prepare($statusSql);
$statusStmt->execute();
$statuses = $statusStmt->fetchAll(PDO::FETCH_ASSOC);

header("Content-Type: application/json");

echo json_encode([
    "total" => (int) $total,
    "statuses" => array_map(function ($status) {
        return [
            "idStatus" => (int) $status["idStatus"],
            "statusName" => $status["statusName"],
            "taskCount" => (int) $status["taskCount"]
        ];
    }, $statuses)
]);

?>
