<?php
session_start();
require_once 'database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.html');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF token validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        http_response_code(403); // Forbidden
        exit(json_encode(['success' => false, 'message' => 'Invalid CSRF token']));
    }

    $user_id = $_SESSION['user_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $status = 'upcoming'; // Default status for new appointments

    try {
        $stmt = $db->prepare("INSERT INTO appointments (user_id, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $appointment_date, $appointment_time, $status]);

        http_response_code(200); // OK
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        http_response_code(500); // Internal Server Error
        exit(json_encode(['success' => false, 'message' => 'Booking failed']));
    }
}
?>
