<?php
require_once __DIR__ . '/../includes/authentikopoihsh.php';
requireRole(1);
require_once __DIR__ . '/../config/database.php';

$stmt = $pdo->prepare(
    'SELECT r.reservation_id, b.title, b.author, r.reservation_date, r.expires_at, r.status
     FROM reservations r
     INNER JOIN books b ON b.book_id = r.book_id
     WHERE r.user_id = :user_id
     ORDER BY r.reservation_date DESC'
);
$stmt->execute(['user_id' => (int) $_SESSION['user_id']]);
$reservations = $stmt->fetchAll();

$statusLabels = [
    'active' => 'Ενεργή',
    'fulfilled' => 'Ολοκληρωμένη',
    'cancelled' => 'Ακυρωμένη',
    'expired' => 'Έληξε',
];

include __DIR__ . '/../includes/header.php';
?>

<section class="container mt-4">
    <h2>Οι Κρατήσεις Μου</h2>
    <p>
        Εδώ εμφανίζονται οι κρατήσεις βιβλίων που έχετε υποβάλει.
    </p>

    <?php if ($reservations): ?>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>
                            Βιβλίο
                        </th>

                        <th>
                            Συγγραφέας
                        </th>

                        <th>
                            Ημερομηνία κράτησης
                        </th>

                        <th>
                            Λήξη κράτησης
                        </th>

                        <th>
                            Κατάσταση
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $reservation): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($reservation['title']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($reservation['author']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(date('d/m/Y H:i', strtotime($reservation['reservation_date']))) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(date('d/m/Y H:i', strtotime($reservation['expires_at']))) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($statusLabels[$reservation['status']] ?? $reservation['status']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>

        <p class="empty-state">

            Δεν έχετε κάνει ακόμα κάποια κράτηση.

        </p>

    <?php endif; ?>

    <a href="../dashboard.php" class="btn mt-3">

        Επιστροφή στο Dashboard
    </a>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
