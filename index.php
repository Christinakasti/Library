<?php
session_start();
require 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Municipal Library - Home</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="css/style.css">
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</head>
<body>
<header>
    <div class="logo">📚 Municipal Library</div>
    <nav>
        <a href="index.php">Home</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main>
    <section class="hero">
        <h1>Welcome to the Municipal Library</h1>
        <p>Discover thousands of books, reserve them online, and pick them up at your convenience.</p>
    </section>

    <section class="about">
        <h2>About Us</h2>
        <p>Our library has been serving the community since 1985. We offer a wide collection of books, magazines, and digital resources. Members can borrow up to 5 books at a time for 14 days.</p>
        <p>Opening hours: Monday to Friday 09:00–20:00, Saturday 10:00–14:00.</p>
    </section>

    <section class="map-section">
        <h2>Find Us</h2>
        <div id="map"></div>
    </section>
</main>
<footer>
    <p>&copy; <?= date('Y') ?> Municipal Library. All rights reserved.</p>
</footer>
<script src="js/map.js"></script>
</body>
</html>
