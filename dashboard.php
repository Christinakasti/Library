<?php
require 'includes/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Πίνακας Ελέγχου - Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="logo">📚 Δημοτική Βιβλιοθήκη</div>
    <nav>
        <a href="dashboard.php">Πίνακας Ελέγχου</a>
        <a href="logout.php">Αποσύνδεση</a>
    </nav>
</header>
<main>
    <h1>Καλώς ήρθες, <?= htmlspecialchars($_SESSION['username']) ?></h1>
    <p>Είστε συνδεδεμένος/η ως <strong><?= $_SESSION['role_id'] == 1 ? 'Μέλος' : 'Βιβλιοθηκονόμος' ?></strong>.</p>

    <div class="dashboard-menu">
        <?php if ($_SESSION['role_id'] == 1): ?>
            <h2>Μενού Μέλους</h2>
            <ul>
                <li><a href="member/catalog.php">📖 Κατάλογος Βιβλίων</a></li>
                <li><a href="member/reservations.php">📅 Οι Κρατήσεις μου</a></li>
                <li><a href="member/loans.php">📚 Οι Δανεισμοί μου</a></li>
            </ul>
        <?php else: ?>
            <h2>Μενού Βιβλιοθηκονόμου</h2>
            <ul>
                <li><a href="librarian/books.php">📚 Διαχείριση Βιβλίων</a></li>
                <li><a href="librarian/reservations.php">📅 Διαχείριση Κρατήσεων</a></li>
                <li><a href="librarian/loans.php">📖 Διαχείριση Δανεισμών</a></li>
            </ul>
        <?php endif; ?>
    </div>
</main>
<footer>
    <p>&copy; <?= date('Y') ?> Δημοτική Βιβλιοθήκη. Με την επιφύλαξη παντός δικαιώματος.</p>
</footer>
</body>
</html>