<?php
session_start();
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Log the user in
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header('Location: ../dashboard.php');
            exit;
        } else {
            // Handle invalid credentials
            header('Location: ../login.html?error=invalid_credentials');
            exit;
        }
    } catch (PDOException $e) {
        // Handle database errors
        header('Location: ../login.html?error=database_error');
        exit;
    }
}
?>
