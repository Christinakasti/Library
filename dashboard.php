<?php
require 'includes/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Municipal Library</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="logo">📚 Municipal Library</div>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>
<main>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></h1>
    <p>You are logged in as <strong><?= $_SESSION['role_id'] == 1 ? 'Member' : 'Librarian' ?></strong>.</p>

    <div class="dashboard-menu">
        <?php if ($_SESSION['role_id'] == 1): ?>
            <h2>Member Menu</h2>
            <ul>
                <li><a href="member/catalog.php">📖 Book Catalog</a></li>
                <li><a href="member/reservations.php">📅 My Reservations</a></li>
                <li><a href="member/loans.php">📚 My Loans</a></li>
            </ul>
        <?php else: ?>
            <h2>Librarian Menu</h2>
            <ul>
                <li><a href="librarian/books.php">📚 Manage Books</a></li>
                <li><a href="librarian/reservations.php">📅 Manage Reservations</a></li>
                <li><a href="librarian/loans.php">📖 Manage Loans</a></li>
            </ul>
        <?php endif; ?>
    </div>
</main>
<footer>
    <p>&copy; <?= date('Y') ?> Municipal Library. All rights reserved.</p>
</footer>
</body>
</html>