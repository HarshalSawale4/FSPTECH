<?php
header('Content-Type: application/json');
require_once '../../config/db.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$service = trim($_POST['service_interest'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Name and email are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO consultations (name, email, phone, service_interest, message) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$name, $email, $phone, $service, $message]);

echo json_encode(['success' => true, 'message' => 'Thank you! We will contact you within 24 hours.']);
?>