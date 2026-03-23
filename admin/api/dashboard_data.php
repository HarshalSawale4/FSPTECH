<?php
header('Content-Type: application/json');
require_once '../../config/db.php';

$blogs = $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
$services = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$testimonials = $pdo->query("SELECT COUNT(*) FROM testimonials")->fetchColumn();
$contacts = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$consultations = $pdo->query("SELECT COUNT(*) FROM consultations")->fetchColumn();

echo json_encode(['blogs' => $blogs, 'services' => $services, 'testimonials' => $testimonials, 'contacts' => $contacts, 'consultations' => $consultations]);
?>