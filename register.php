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

    // Server-side validation
    if (strlen($username) < 3) $errors[] = "Username must be at least 3 characters.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
    if (strlen($password) < 8) $errors[] = "Password must be at least 8 characters.";

    if ($role === 'member' && $code !== 'MEMB2026') {
        $errors[] = "Invalid registration code for member.";
    } elseif ($role === 'librarian' && $code !== 'LIBR2026') {
        $errors[] = "Invalid registration code for librarian.";
    } elseif ($role !== 'member' && $role !== 'librarian') {
        $errors[] = "Please select a role.";
    }

    // Έλεγχος αν υπάρχει ήδη
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? OR username = ?");
    $stmt->execute([$email, $username]);
    if ($stmt->fetch()) $errors[] = "Username or email already exists.";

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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Municipal Library</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="logo">📚 Municipal Library</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </nav>
</header>
<main>
    <div class="form-container">
        <h2>Create an Account</h2>
        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <?php foreach ($errors as $e): ?>
                    <p><?= htmlspecialchars($e) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form id="registerForm" method="POST" action="register.php">
            <label>Username:</label>
            <input type="text" name="username" id="username" required>

            <label>Email:</label>
            <input type="email" name="email" id="email" required>

            <label>Password:</label>
            <input type="password" name="password" id="password" required>

            <label>Role:</label>
            <select name="role" id="role" required>
                <option value="">-- Select --</option>
                <option value="member">Member</option>
                <option value="librarian">Librarian</option>
            </select>

            <label>Registration Code:</label>
            <input type="text" name="registration_code" id="registration_code" required>

            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</main>
<footer>
    <p>&copy; <?= date('Y') ?> Municipal Library. All rights reserved.</p>
</footer>
<script src="js/validation.js"></script>
</body>
</html>