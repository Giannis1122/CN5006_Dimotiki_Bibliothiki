<?php

require_once '../includes/authentikopoihsh.php';

requireRole(2);
include '../includes/header.php';
?>

<div class="container mt-4">

<h2> 
    Διαχείρηση Δανεισμών
</h2>

<a href="../dashboard.php" class="btn">
    Επιστροφή στο Dashboard 
</a>

</div>

<?php 

include '../includes/footer.php'; 
?>