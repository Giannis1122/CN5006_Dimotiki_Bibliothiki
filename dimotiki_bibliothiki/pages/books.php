<?php

require_once '../includes/authentikopoihsh.php';

requireRole(1);
include '../includes/header.php';
?>

<div class="container mt-4">

    <h2>
        Κατάλογος Βιβλίων
    </h2>


    <a href="../dashboard.php" class="btn">
        Επιστροφή στο Dashboard
    </a>
    
</div>
<?php 
include '../includes/footer.php'; 
?>