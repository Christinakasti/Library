<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="css/style.css">
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</head>
<body>
<header>
    <div class="logo">📚 Δημοτική Βιβλιοθήκη</div>
    <nav>
        <a href="index.php">Αρχική</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Πίνακας Ελέγχου</a>
            <a href="logout.php">Αποσύνδεση</a>
        <?php else: ?>
            <a href="login.php">Σύνδεση</a>
            <a href="register.php">Εγγραφή</a>
        <?php endif; ?>
    </nav>
</header>
<main>
    