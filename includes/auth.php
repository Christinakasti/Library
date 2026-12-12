<?php
// Έλεγχος session και ρόλων
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Αν ο χρήστης δεν είναι συνδεδεμένος, πάει στο login
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../login.php');
        exit;
    }
}

// Αν ο χρήστης δεν έχει τον σωστό ρόλο, εμφανίζει Forbidden Action
function requireRole($allowedRoleId) {
    requireLogin();
    if ($_SESSION['role_id'] != $allowedRoleId) {
        http_response_code(403);
        die('<h1>Forbidden Action</h1><p>You do not have permission to access this page.</p><p><a href="../dashboard.php">Back to Dashboard</a></p>');
    }
}
?>
