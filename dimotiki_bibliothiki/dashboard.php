<?php
require_once 'includes/authentikopoihsh.php';
requireLogin();

$role_id = (int)$_SESSION['role_id'];
$role_label = ($role_id === 2) ? 'Βιβλιοθηκονόμος' : 'Μέλος';

include 'includes/header.php';
?>

<div class="container dashboard-layout">

    <aside class="sidebar">
        <h3>
            Μενού (<?= $role_label ?>)
        </h3>

        <ul class="sidebar-menu">

            <li>
                <a href="dashboard.php" class="active">
                    🏠 Αρχική Dashboard
                </a>
            </li>

            <?php if ($role_id === 1): ?>

                <li>
                    <a href="pages/books.php">
                        📚 Κατάλογος Βιβλίων
                    </a>
                </li>
                
                <li>
                    <a href="pages/oi_krathseis_mou.php">
                        🔖 Οι Κρατήσεις μου
                    </a>
                </li>

                <li>
                    <a href="pages/oi_daneismoi_mou.php">
                        📖 Οι Δανεισμοί μου
                    </a>
                </li>

            <?php elseif ($role_id === 2): ?>

                <li>
                    <a href="pages/diaxeirisibibliwn.php">
                        ➕ Διαχείριση Βιβλίων
                    </a>
                </li>

                <li>
                    <a href="pages/diaxeirhsh_krathsewn.php">
                        📋 Διαχείριση Κρατήσεων
                    </a>
                </li>

                <li>
                    <a href="pages/diaxeirhsh_daneismwn.php">
                        🔄 Διαχείριση Δανεισμών
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </aside>

    <section class="dashboard-content">

        <h2>
            Καλώς ήρθες, <?= htmlspecialchars($_SESSION['username']) ?>!
        </h2>

        <p>
            Έχετε συνδεθεί με τον ρόλο: <strong><?= $role_label ?></strong>.
        </p>

        <div class="card mt-3">

            <h4>Κατάσταση Συστήματος</h4>

            <p>
                Το σύστημα της Δημοτικής Βιβλιοθήκης λειτουργεί κανονικά. Μπορείτε να περιηγηθείτε στον κατάλογο βιβλίων, να κάνετε κρατήσεις και να διαχειριστείτε τους δανεισμούς σας.
            </p>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>