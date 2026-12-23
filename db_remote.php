<?php

$host = "mysql-tamara.alwaysdata.net";
$dbname = "tamara_to_do_list";
$username = "tamara";
$password = "Tamara2007Hasanova";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

?>