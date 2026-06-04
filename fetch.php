<?php
require "db.php";

$sql = "SELECT * FROM attendance ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($data);
?>