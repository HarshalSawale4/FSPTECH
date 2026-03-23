<?php
header('Content-Type: application/json');
require_once '../../config/db.php';

$action = $_GET['action'] ?? '';

if ($action == 'list') {
    $stmt = $pdo->query("SELECT * FROM blogs ORDER BY id DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

if ($action == 'get' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    exit;
}

if ($action == 'create') {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare("INSERT INTO blogs (title, description, date, image_url) VALUES (?, ?, ?, ?)");
    $stmt->execute([$data['title'], $data['description'], $data['date'], $data['image_url']]);
    echo json_encode(['id' => $pdo->lastInsertId()]);
    exit;
}

if ($action == 'update' && isset($_GET['id'])) {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare("UPDATE blogs SET title=?, description=?, date=?, image_url=? WHERE id=?");
    $stmt->execute([$data['title'], $data['description'], $data['date'], $data['image_url'], $_GET['id']]);
    echo json_encode(['success' => true]);
    exit;
}

if ($action == 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    echo json_encode(['success' => true]);
    exit;
}
?>