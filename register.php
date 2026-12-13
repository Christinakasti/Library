<?php
require 'includes/db.php';
session_start();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    $code = trim($_POST['registration_code'] ?? '');

    if (strlen($username) < 3) $errors[] = "Το όνομα χρήστη πρέπει να είναι τουλάχιστον 3 χαρακτήρες.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Μη έγκυρη μορφή email.";
    if (strlen($password) < 8) $errors[] = "Ο κωδικός πρέπει να είναι τουλάχιστον 8 χαρακτήρες.";

    if ($role === 'member' && $code !== 'MEMB2026') {
        $errors[] = "Λάθος κωδικός εγγραφής για μέλος.";
    } elseif ($role === 'librarian' && $code !== 'LIBR2026') {
        $errors[] = "Λάθος κωδικός εγγραφής για βιβλιοθηκονόμο.";
    } elseif ($role !== 'member' && $role !== 'librarian') {
        $errors[] = "Παρακαλώ επιλέξτε ρόλο.";
    }

    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? OR username = ?");
    $stmt->execute([$email, $username]);
    if ($stmt->fetch()) $errors[] = "Το όνομα χρήστη ή το email υπάρχει ήδη.";

    if (empty($errors)) {
        $role_id = ($role === 'member') ? 1 : 2;
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $hash, $role_id]);
        header('Location: login.php?registered=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Εγγραφή - Δημοτική Βιβλιοθήκη</title>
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
        <h2>Δημιουργία Λογαριασμού</h2>
        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <?php foreach ($errors as $e): ?>
                    <p><?= htmlspecialchars($e) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form id="registerForm" method="POST" action="register.php">
            <label>Όνομα χρήστη:</label>
            <input type="text" name="username" id="username" required>

            <label>Email:</label>
            <input type="email" name="email" id="email" required>

            <label>Κωδικός:</label>
            <input type="password" name="password" id="password" required>

            <label>Ρόλος:</label>
            <select name="role" id="role" required>
                <option value="">-- Επιλέξτε --</option>
                <option value="member">Μέλος</option>
                <option value="librarian">Βιβλιοθηκονόμος</option>
            </select>

            <label>Κωδικός Εγγραφής:</label>
            <input type="text" name="registration_code" id="registration_code" required>

            <button type="submit">Εγγραφή</button>
        </form>
        <p>Έχετε ήδη λογαριασμό; <a href="login.php">Συνδεθείτε εδώ</a></p>
    </div>
</main>
<footer>
    <p>&copy; <?= date('Y') ?> Δημοτική Βιβλιοθήκη. Με την επιφύλαξη παντός δικαιώματος.</p>
</footer>
<script src="js/validation.js"></script>
</body>
</html>