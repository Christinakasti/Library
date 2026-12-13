<?php
require '../includes/auth.php';
requireRole(1); // 1 = Member
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
<title>Οι Κρατήσεις μου...</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
    <div class="logo">📚 Δημοτική Βιβλιοθήκ</div>
    <nav>
        <a href="../dashboard.php">Πίνακας Ελέγχου</a>
        <a href="../logout.php">Αποσύνδεση</a>
    </nav>
</header>
<main>
<h1>Οι Κρατήσεις μου</h1>
    <p>Αυτή η σελίδα θα υλοποιηθεί στο Μέρος Β (CW2).</p>
</main>
<footer>
    <p>&copy; <?= date('Y') ?> Δημοτική Βιβλιοθήκη. Με την επιφύλαξη παντός δικαιώματος.</p>
</footer>
</body>
</html>