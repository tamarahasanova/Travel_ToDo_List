<?php
require_once "db.php";
header("Content-Type: application/json; charset=utf-8");

try {
    $conditions = [];
    $values = [];

    if (!empty($_GET["startDate"])) {
        $conditions[] = "task.createdDate >= ?";
        $values[] = $_GET["startDate"];
    }
    if (!empty($_GET["endDate"])) {
        $conditions[] = "task.createdDate <= ?";
        $values[] = $_GET["endDate"];
    }
    if (!empty($_GET["status"])) {
        $conditions[] = "task.idStatus = ?";
        $values[] = (int) $_GET["status"];
    }
    if (!empty($_GET["priority"])) {
        $conditions[] = "task.idPriority = ?";
        $values[] = (int) $_GET["priority"];
    }
    if (!empty($_GET["category"])) {
        $conditions[] = "EXISTS (
            SELECT 1 FROM task_category AS chosen
            WHERE chosen.idTask = task.idTask AND chosen.idCategory = ?
        )";
        $values[] = (int) $_GET["category"];
    }

    $where = count($conditions) ? " WHERE " . implode(" AND ", $conditions) : "";

    $stmt = $pdo->prepare(
        "SELECT COUNT(*) AS total,
                COALESCE(SUM(idStatus = 3), 0) AS completed,
                COALESCE(SUM(dueDate < CURDATE() AND idStatus NOT IN (3,4)), 0) AS overdue,
                COALESCE(SUM(idStatus = 2), 0) AS inProgress
         FROM task" . $where
    );
    $stmt->execute($values);
    $k = $stmt->fetch(PDO::FETCH_ASSOC);
    $total = (int)$k["total"];
    $completed = (int)$k["completed"];

    $queries = [
        "status" => "SELECT status.statusName AS label, COUNT(*) AS total
                     FROM task INNER JOIN status ON task.idStatus = status.idStatus" . $where .
                    " GROUP BY status.idStatus, status.statusName ORDER BY status.idStatus",
        "priority" => "SELECT priority.priorityName AS label, COUNT(*) AS total
                       FROM task INNER JOIN priority ON task.idPriority = priority.idPriority" . $where .
                      " GROUP BY priority.idPriority, priority.priorityName ORDER BY priority.idPriority",
        "category" => "SELECT category.categoryName AS label, COUNT(DISTINCT task.idTask) AS total
                       FROM task INNER JOIN task_category ON task.idTask = task_category.idTask
                       INNER JOIN category ON task_category.idCategory = category.idCategory" . $where .
                      " GROUP BY category.idCategory, category.categoryName ORDER BY total DESC",
        "monthly" => "SELECT DATE_FORMAT(task.createdDate, '%Y-%m') AS month, COUNT(*) AS total
                      FROM task" . $where .
                     " GROUP BY DATE_FORMAT(task.createdDate, '%Y-%m') ORDER BY month"
    ];

    $result = [];
    foreach ($queries as $key => $sql) {
        $s = $pdo->prepare($sql);
        $s->execute($values);
        $result[$key] = $s->fetchAll(PDO::FETCH_ASSOC);
    }

    $deadlineBase = "SELECT task.idTask, task.label, task.dueDate,
                            priority.priorityName, status.statusName
                     FROM task
                     INNER JOIN priority ON task.idPriority = priority.idPriority
                     INNER JOIN status ON task.idStatus = status.idStatus";
    $extra = "task.dueDate IS NOT NULL AND task.dueDate < CURDATE()
              AND task.idStatus NOT IN (3,4)";
    $sql = $deadlineBase . ($where ? $where . " AND " : " WHERE ") . $extra .
           " ORDER BY task.dueDate ASC LIMIT 8";
    $s = $pdo->prepare($sql);
    $s->execute($values);
    $overdue = $s->fetchAll(PDO::FETCH_ASSOC);

    $extra = "task.dueDate IS NOT NULL AND task.dueDate >= CURDATE()
              AND task.dueDate <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
              AND task.idStatus NOT IN (3,4)";
    $sql = $deadlineBase . ($where ? $where . " AND " : " WHERE ") . $extra .
           " ORDER BY task.dueDate ASC LIMIT 8";
    $s = $pdo->prepare($sql);
    $s->execute($values);
    $upcoming = $s->fetchAll(PDO::FETCH_ASSOC);

    $taskSql = "SELECT task.label, task.createdDate, task.dueDate,
                       category.categoryName, status.statusName,
                       priority.priorityName, companion.companionName,
                       CASE
                         WHEN task.dueDate IS NULL THEN 'No due date'
                         WHEN task.dueDate < CURDATE() AND task.idStatus NOT IN (3,4) THEN 'Overdue'
                         WHEN task.dueDate >= CURDATE() AND task.dueDate <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND task.idStatus NOT IN (3,4) THEN 'Upcoming'
                         WHEN task.idStatus = 3 THEN 'Completed'
                         WHEN task.idStatus = 4 THEN 'Cancelled'
                         ELSE 'Scheduled'
                       END AS deadlineGroup
                FROM task
                LEFT JOIN task_category ON task.idTask = task_category.idTask
                LEFT JOIN category ON task_category.idCategory = category.idCategory
                INNER JOIN status ON task.idStatus = status.idStatus
                INNER JOIN priority ON task.idPriority = priority.idPriority
                INNER JOIN companion ON task.idCompanion = companion.idCompanion" . $where . "
                ORDER BY task.dueDate IS NULL, task.dueDate, task.label";
    $taskStmt = $pdo->prepare($taskSql);
    $taskStmt->execute($values);
    $tasks = $taskStmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "tasks" => $tasks,
        "kpis" => [
            "totalTasks" => $total,
            "completedTasks" => $completed,
            "completionRate" => $total ? round($completed / $total * 100, 1) : 0,
            "overdueTasks" => (int)$k["overdue"],
            "inProgressTasks" => (int)$k["inProgress"]
        ],
        "status" => $result["status"],
        "priority" => $result["priority"],
        "category" => $result["category"],
        "monthly" => $result["monthly"],
        "overdue" => $overdue,
        "upcoming" => $upcoming
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Could not generate reports. Check the database connection and query."]);
}
?>