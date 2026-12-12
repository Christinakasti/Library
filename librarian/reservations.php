<?php
require '../includes/auth.php';
requireRole(2); // 2 = Librarian
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Reservations - Municipal Library</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
    <div class="logo">📚 Municipal Library</div>
    <nav>
        <a href="../dashboard.php">Dashboard</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>
<main>
    <h1>Manage Reservations</h1>
    <p>This page will be implemented in Part B (CW2).</p>
</main>
<footer>
    <p>&copy; <?= date('Y') ?> Municipal Library. All rights reserved.</p>
</footer>
</body>
</html>
