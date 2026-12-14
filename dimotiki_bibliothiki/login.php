<?php
require_once 'config/database.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
        $error = "Παρακαλώ συμπληρώστε έγκυρο email και κωδικό πρόσβασης.";
    } else {
        $stmt = $pdo->prepare("SELECT user_id, username, password_hash, role_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = (int)$user['role_id'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Λάθος email ή κωδικός πρόσβασης.";
        }
    }
}

include 'includes/header.php';
?>

<div class="container form-wrapper">

    <h2>
        Σύνδεση Χρήστη
    </h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form id="loginForm" method="POST" action="login.php" novalidate>
        <div class="form-group">
            
            <label for="email">
                Email *
            </label>

            <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            <small class="error-msg" id="loginEmailError"></small>
        </div>

        <div class="form-group">
            
            <label for="password">
                Password *
            </label>

            <input type="password" id="password" name="password" required>
            <small class="error-msg" id="loginPasswordError"></small>
        </div>

        <button type="submit" class="btn w-100">

            Σύνδεση
        </button>

    </form>
</div>


<?php include 'includes/footer.php'; ?>