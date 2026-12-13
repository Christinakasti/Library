<?php
require '../includes/auth.php';
requireRole(2); // 2 = Librarian
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Διαχείριση Κρατήσεων - Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
    <div class="logo">📚 Δημοτική Βιβλιοθήκη</div>
    <nav>
        <a href="../dashboard.php">Πίνακας Ελέγχου</a>
        <a href="../logout.php">Αποσύνδεση</a>
    </nav>
</header>
<main>
    <h1>Διαχείριση Κρατήσεων</h1>
    <p>Αυτή η σελίδα θα υλοποιηθεί στο Μέρος Β (CW2).</p>
</main>
<footer>
    <p>&copy; <?= date('Y') ?> Δημοτική Βιβλιοθήκη. Με την επιφύλαξη παντός δικαιώματος.</p>
</footer>
</body>
</html>
