<?php
header('Content-Type: application/json');
require_once '../../config/db.php';

try {
    $stmt = $pdo->query("SELECT id, title, description, date, image_url FROM blogs ORDER BY id DESC");
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($blogs);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>