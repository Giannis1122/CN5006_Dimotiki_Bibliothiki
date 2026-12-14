<?php
require_once 'config/database.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role_id = (int)($_POST['role_id'] ?? 0);
    $reg_code = trim($_POST['reg_code'] ?? '');

    // Έλεγχος 
    if (strlen($username) < 5) {
        $errors[] = "Το username πρέπει να έχει τουλάχιστον 5 χαρακτήρες.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Μη έγκυρη διεύθυνση email.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 8 χαρακτήρες.";
    }
    
    if (!in_array($role_id, [1, 2], true)) {
        $errors[] = "Παρακαλώ επιλέξτε έγκυρο ρόλο.";
    }

    // Έλεγχος κωδικού εγγραφής
    if ($role_id === 1 && $reg_code !== 'MEMB2026') {
        $errors[] = "Λάθος ειδικός κωδικός εγγραφής για Μέλος.";
    } elseif ($role_id === 2 && $reg_code !== 'LIBR2026') {
        $errors[] = "Λάθος ειδικός κωδικός εγγραφής για Βιβλιοθηκονόμο.";
    }

    if (empty($errors)) {
        // Έλεγχος αν υπάρχει ήδη username ή email
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $errors[] = "Το username ή το email χρησιμοποιείται ήδη.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)");
            $insert->execute([$username, $email, $hash, $role_id]);
            $success = "Η εγγραφή ολοκληρώθηκε με επιτυχία! Μπορείτε πλέον να συνδεθείτε.";
        }
    }
}

include 'includes/header.php';
?>

<div class="container form-wrapper">

    <h2>
        Εγγραφή Χρήστη
    </h2>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li>
                        <?= htmlspecialchars($err) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success">
             <?= htmlspecialchars($success) ?>  <a href="login.php">Σύνδεση εδώ</a>
        </div>
    <?php endif; ?>

    <form id="registerForm" method="POST" action="register.php" novalidate>

        <div class="form-group">

            <label for="username">
                Username *
            </label>

            <input type="text" id="username" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
            <small class="error-msg" id="usernameError"></small>
        </div>

        <div class="form-group">
            
            <label for="email">
                Email *
            </label>

            <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>

            <small class="error-msg" id="emailError"></small>
        </div>

        <div class="form-group">
            <label for="password">
                Password *
            </label>

            <input type="password" id="password" name="password" required>

            <small class="error-msg" id="passwordError"></small>
        </div>

        <div class="form-group">
            <label for="role_id">
                Ρόλος Χρήστη *
            </label>

            <select id="role_id" name="role_id" required>

                <option value="">
                    -- Επιλέξτε Ρόλο --
                </option>

                <option value="1" <?= (($_POST['role_id'] ?? '') == '1') ? 'selected' : '' ?>>Μέλος</option>
                <option value="2" <?= (($_POST['role_id'] ?? '') == '2') ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option>
            </select>
            <small class="error-msg" id="roleError"></small>
        </div>

        <div class="form-group">
            <label for="reg_code">
                Ειδικός Κωδικός Εγγραφής *
            </label>

            <input type="text" id="reg_code" name="reg_code" placeholder="π.χ. Εισαγάγετε τον κωδικό εγγραφής " required>
            <small class="error-msg" id="codeError"></small>
        </div>

        <button type="submit" class="btn w-100">Ολοκλήρωση Εγγραφής</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>