<?php
session_start();
require_once 'database.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401); // Unauthorized
    exit(json_encode(['success' => false, 'message' => 'Unauthorized']));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF token validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        http_response_code(403); // Forbidden
        exit(json_encode(['success' => false, 'message' => 'Invalid CSRF token']));
    }

    $appointment_id = $_POST['appointment_id'];
    $user_id = $_SESSION['user_id'];

    try {
        $stmt = $db->prepare("UPDATE appointments SET status = 'canceled' WHERE id = ? AND user_id = ?");
        $stmt->execute([$appointment_id, $user_id]);

        if ($stmt->rowCount() > 0) {
            http_response_code(200); // OK
            echo json_encode(['success' => true]);
        } else {
            http_response_code(404); // Not Found or Not Authorized
            echo json_encode(['success' => false, 'message' => 'Appointment not found or not authorized']);
        }
    } catch (PDOException $e) {
        http_response_code(500); // Internal Server Error
        echo json_encode(['success' => false, 'message' => 'An error occurred']);
    }
}
?>
