<?php include 'includes/header.php'; ?>

<section class="hero">
    <div class="container hero-grid">
        <div class="hero-text">
            <h1>

                Καλώς ήρθατε στη Δημοτική Βιβλιοθήκη

            </h1>

            <p>
                Ανακαλύψτε χιλιάδες τίτλους βιβλίων, σπάνιες εκδόσεις και σύγχρονο αναγνωστήριο. Εγγραφείτε ως μέλος για να κάνετε ηλεκτρονικές κρατήσεις αντιτύπων.

            </p>
            <div class="hero-actions">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="register.php" class="btn">
                        Εγγραφή Μέλους
                    </a>

                    <a href="login.php" class="btn-outline">
                        Σύνδεση

                    </a>
                <?php else: ?>
                    <a href="dashboard.php" class="btn">

                        Μετάβαση στο Dashboard

                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="hero-image">
            <img src="images/dimotiki_bibliothiki.jpg" alt="Εξωτερικό κτίριο Δημοτικής Βιβλιοθήκης">
        </div>
    </div>
</section>

<section class="info-section container">

    <h2>Πληροφορίες & Ωράριο Λειτουργίας</h2>

    <div class="cards-grid">
        <div class="card">
            <h3>Συλλογή & Αναγνωστήριο</h3>
            <p>
                Η βιβλιοθήκη διαθέτει μια εκτενή συλλογή βιβλίων, περιοδικών και ψηφιακών πόρων. Το αναγνωστήριο προσφέρει ήσυχο περιβάλλον για μελέτη και έρευνα.
            </p>
        </div>
        <div class="card">
            <h3>Ωράριο</h3>
            <p>
                Δευτέρα – Παρασκευή: 08:00 – 14:00<br>Απογεύματα Δευτέρα-Τετάρτη: 17:00 – 20:00<br>Σάββατο: 09:00 – 14:00
            </p>
        </div>
        <div class="card">
            <h3>Επικοινωνία</h3>
            <p>
               Τηλ: 2810323232<br>Email: info@dimotiki-bibliothiki.gr
            </p>

        </div>
    </div>
</section>

<section class="map-section container">
    <h2>Που Θα Μας Βρείτε</h2>
    <div id="libraryMap"></div>
</section>

<?php include 'includes/footer.php'; ?>