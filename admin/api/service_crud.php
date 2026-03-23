<?php
header('Content-Type: application/json');
require_once '../../config/db.php';

$action = $_GET['action'] ?? '';

if ($action == 'list') {
    $stmt = $pdo->query("SELECT * FROM services ORDER BY id DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

if ($action == 'get' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    exit;
}

if ($action == 'create') {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare("INSERT INTO services (title, description, icon_class) VALUES (?, ?, ?)");
    $stmt->execute([$data['title'], $data['description'], $data['icon_class']]);
    echo json_encode(['id' => $pdo->lastInsertId()]);
    exit;
}

if ($action == 'update' && isset($_GET['id'])) {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare("UPDATE services SET title=?, description=?, icon_class=? WHERE id=?");
    $stmt->execute([$data['title'], $data['description'], $data['icon_class'], $_GET['id']]);
    echo json_encode(['success' => true]);
    exit;
}

if ($action == 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    echo json_encode(['success' => true]);
    exit;
}
?>