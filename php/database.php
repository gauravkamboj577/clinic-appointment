<?php
$config = parse_ini_file(__DIR__ . '/../.env');

$db_host = $config['DB_HOST'];
$db_name = $config['DB_NAME'];
$db_user = $config['DB_USER'];
$db_pass = $config['DB_PASS'];

try {
    $db = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // In a real application, you would log the error to a file.
    // For now, we will just show a generic error message.
    http_response_code(500);
    exit('Database connection failed.');
}
?>
