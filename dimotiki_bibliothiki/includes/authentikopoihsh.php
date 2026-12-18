<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Έλεγχος αν ο χρήστης είναι συνδεδεμένος

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /dimotiki_bibliothiki/login.php");
        exit();
    }
}

// Έλεγχος ρόλου (RBAC)

function requireRole($required_role_id) {
    requireLogin();
    if ((int)$_SESSION['role_id'] !== (int)$required_role_id) {
        http_response_code(403);
        include __DIR__ . '/header.php';
        echo '<div class="container mt-5">
        <div class="alert alert-danger">
        <h2>

        403 - Forbidden Action
        
        </h2>
        <p>

        Δεν μπορείτε να συνδεθείτε σε αυτην την σελίδα.
        
        </p>

    <a href="/dimotiki_bibliothiki/dashboard.php" class="btn">
        Επιστροφή στο Dashboard
    
        </a>
        </div>
        </div>';
        include __DIR__ . '/footer.php';
        exit();
    }
}