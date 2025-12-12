<?php
session_start();
require_once 'database.php';
require_once 'update_appointments.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401); // Unauthorized
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $stmt = $db->prepare("SELECT * FROM appointments WHERE user_id = ? ORDER BY appointment_date, appointment_time");
    $stmt->execute([$user_id]);
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: application/json');
    echo json_encode($appointments);
} catch (PDOException $e) {
    http_response_code(500); // Internal Server Error
    exit;
}
?>
