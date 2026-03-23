<?php
header('Content-Type: application/json');
require_once '../../config/db.php';

try {
    $stmt = $pdo->query("SELECT id, name, role, text, avatar FROM testimonials ORDER BY id DESC");
    $testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($testimonials);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>