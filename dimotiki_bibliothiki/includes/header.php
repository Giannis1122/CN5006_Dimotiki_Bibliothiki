<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base_url = '/dimotiki_bibliothiki';
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="<?= $base_url ?>/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>

<body>

<header class="navbar">

    <div class="container nav-container">

        <a href="<?= $base_url ?>/index.php" class="logo">

             Δημοτική Βιβλιοθήκη
             
        </a>
        <button class="menu-toggle" id="menuToggle" aria-label="Menu">☰</button>

        <nav class="nav-links" id="navLinks">
            
            <a href="<?= $base_url ?>/index.php">
                Αρχική
            </a>


            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= $base_url ?>/dashboard.php">
                    Dashboard
                </a>
                <a href="<?= $base_url ?>/logout.php" class="btn-outline">

                    Αποσύνδεση (<?= htmlspecialchars($_SESSION['username']) ?>)

                </a>
            <?php else: ?>

                <a href="<?= $base_url ?>/login.php">
                    Σύνδεση
                </a>
                <a href="<?= $base_url ?>/register.php" class="nav-register-btn">
                    Εγγραφή
                </a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>