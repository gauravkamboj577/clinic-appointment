<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

// Generate CSRF token if it doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo $csrf_token; ?>">
    <title>Dashboard - Navjeevan Homeopathic Clinic</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Navjeevan Homeopathic</div>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="php/logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="dashboard">
            <h1>My Appointments</h1>
            <div class="appointments">
                <h2>Upcoming Appointments</h2>
                <!-- Appointments will be dynamically loaded here -->
                <p>You have no upcoming appointments.</p>
            </div>
            <div class="appointments">
                <h2>Attended Appointments</h2>
                <!-- Appointments will be dynamically loaded here -->
                <p>You have no attended appointments.</p>
            </div>
            <div class="appointments">
                <h2>Canceled Appointments</h2>
                <!-- Appointments will be dynamically loaded here -->
                <p>You have no canceled appointments.</p>
            </div>
            <div class="book-appointment">
                <h2>Book a New Appointment</h2>
                <form id="book-appointment-form" action="php/book_appointment.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <label for="appointment_date">Date:</label>
                    <input type="date" id="appointment_date" name="appointment_date" required>
                    <label for="appointment_time">Time:</label>
                    <input type="time" id="appointment_time" name="appointment_time" required>
                    <button type="submit" class="btn">Book Appointment</button>
                </form>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2024 Navjeevan Homeopathic Clinic. All rights reserved.</p>
    </footer>
    <script src="js/main.js"></script>
</body>
</html>
