<?php
header('Content-Type: application/json');
require_once '../../config/db.php';

$stmt = $pdo->query("SELECT * FROM services");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($services);
?>