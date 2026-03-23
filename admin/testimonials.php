<?php
header('Content-Type: application/json');
require_once '../../config/db.php';

$action = $_GET['action'] ?? '';

if ($action == 'list') {
    $stmt = $pdo->query("SELECT * FROM testimonials ORDER BY id DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

if ($action == 'get' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    exit;
}

if ($action == 'create') {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare("INSERT INTO testimonials (name, role, text, avatar) VALUES (?, ?, ?, ?)");
    $stmt->execute([$data['name'], $data['role'], $data['text'], substr($data['name'], 0, 2)]);
    echo json_encode(['id' => $pdo->lastInsertId()]);
    exit;
}

if ($action == 'update' && isset($_GET['id'])) {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare("UPDATE testimonials SET name=?, role=?, text=?, avatar=? WHERE id=?");
    $stmt->execute([$data['name'], $data['role'], $data['text'], substr($data['name'], 0, 2), $_GET['id']]);
    echo json_encode(['success' => true]);
    exit;
}

if ($action == 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    echo json_encode(['success' => true]);
    exit;
}
?>