<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $to = 'contact@navjeevanclinic.com';
    $subject = 'New Contact Form Submission';
    $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
    $headers = "From: $email";

    // Note: The mail() function is not always reliable.
    // For a production environment, it's recommended to use a library
    // like PHPMailer with an SMTP server.
    if (mail($to, $subject, $body, $headers)) {
        header('Location: ../contact.html?success=true');
    } else {
        header('Location: ../contact.html?error=mail_failed');
    }
} else {
    header('Location: ../contact.html');
}
?>
