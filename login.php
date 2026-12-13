<?php
require 'includes/db.php';
session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id'] = $user['role_id'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Λάθος email ή κωδικός.";
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Σύνδεση - Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="logo">📚 Δημοτική Βιβλιοθήκη</div>
    <nav>
        <a href="index.php">Αρχική</a>
        <a href="login.php">Σύνδεση</a>
        <a href="register.php">Εγγραφή</a>
    </nav>
</header>
<main>
    <div class="form-container">
        <h2>Σύνδεση</h2>
        <?php if (isset($_GET['registered'])): ?>
            <p class="success-box">Η εγγραφή ήταν επιτυχής! Παρακαλώ συνδεθείτε.</p>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="error-box"><p><?= htmlspecialchars($error) ?></p></div>
        <?php endif; ?>
        <form method="POST" action="login.php">
            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Κωδικός:</label>
            <input type="password" name="password" required>

            <button type="submit">Σύνδεση</button>
        </form>
        <p>Δεν έχετε λογαριασμό; <a href="register.php">Εγγραφείτε εδώ</a></p>
    </div>
</main>
<footer>
    <p>&copy; <?= date('Y') ?> Δημοτική Βιβλιοθήκη. Με την επιφύλαξη παντός δικαιώματος.</p>
</footer>
</body>
</html>