<?php
session_start();
require 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Δημοτική Βιβλιοθήκη - Αρχική</title>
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
    <section class="hero">
        <h1>Καλώς ήρθατε στη Δημοτική Βιβλιοθήκη</h1>
        <p>Ανακαλύψτε χιλιάδες βιβλία, κάντε κρατήσεις online και παραλάβετε τα με την άνεσή σας.</p>
    </section>

    <section class="about">
        <h2>Σχετικά με εμάς</h2>
        <div class="about-content">
            <div class="about-text">
                <p>Καλώς ήρθατε στη Δημοτική Βιβλιοθήκη Αθήνας! Εξυπηρετούμε την κοινότητα από το 1985. Προσφέρουμε μια μεγάλη συλλογή βιβλίων, περιοδικών και ψηφιακών πόρων.</p>
                
                <p>Τα μέλη μπορούν να δανειστούν έως 5 βιβλία κάθε φορά για 14 ημέρες. Το φιλικό μας προσωπικό είναι πάντα εδώ για να σας βοηθήσει να βρείτε το επόμενο αγαπημένο σας βιβλίο.</p>
                
                <p>Ώρες λειτουργίας: Δευτέρα - Παρασκευή 09:00–20:00, Σάββατο 10:00–14:00.</p>
            </div>
            <div class="about-image">
                <img src="pictures/library1.jpg" alt="Εσωτερικό Βιβλιοθήκης">
            </div>
        </div>
    </section>
    
    <section class="cards">
        <div class="card">
            <img src="pictures/books.jpg" alt="Βιβλία" style="width: 100%; border-radius: 8px; margin-bottom: 15px;">
            <h3>Χιλιάδες Βιβλία</h3>
            <p>Εξερευνήστε την τεράστια συλλογή μας από βιβλία λογοτεχνίας, επιστήμης και ιστορίας.</p>
        </div>
                <div class="card">
            <img src="pictures/study.jpg" alt="Χώρος Μελέτης" style="width: 100%; border-radius: 8px; margin-bottom: 15px;">
            <h3>Χώροι Μελέτης</h3>
            <p>Ήσυχες περιοχές για ανάγνωση και μελέτη, εξοπλισμένες με δωρεάν Wi-Fi.</p>
        </div>
                      <div class="card">
            <img src="pictures/events.jpg" alt="Κοινωνικές Εκδηλώσεις" style="width: 100%; border-radius: 8px; margin-bottom: 15px;">
            <h3>Κοινωνικές Εκδηλώσεις</h3>
            <p>Συμμετέχετε στις εβδομαδιαίες λέσχες βιβλίου και στις παρουσιάσεις συγγραφέων.</p>
        </div>
    </section>

    <section class="map-section">
        <h2>Βρείτε μας</h2>
        <div id="map"></div>
    </section>
</main>
<footer>
    <p>&copy; <?= date('Y') ?> Δημοτική Βιβλιοθήκη. Με την επιφύλαξη παντός δικαιώματος.</p>
</footer>
<script src="js/map.js"></script>
</body>
</html>