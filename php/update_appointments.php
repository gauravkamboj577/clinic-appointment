<?php
// This script is meant to be included and run by other scripts.
// It updates the status of past appointments from 'upcoming' to 'attended'.

require_once 'database.php';

try {
    // Get the current date
    $current_date = date('Y-m-d');

    // Prepare the statement to update appointments
    // It finds appointments with status 'upcoming' that are in the past
    // and updates their status to 'attended'.
    $stmt = $db->prepare("UPDATE appointments SET status = 'attended' WHERE status = 'upcoming' AND appointment_date < ?");

    // Execute the statement
    $stmt->execute([$current_date]);

} catch (PDOException $e) {
    // In a real application, you would log this error instead of echoing it.
    // For now, we will fail silently to not break the frontend if something goes wrong.
}
?>
