document.addEventListener("DOMContentLoaded", () => {
   
    const menuToggle = document.getElementById("menuToggle");
    const navLinks = document.getElementById("navLinks");
    if (menuToggle && navLinks) {
        menuToggle.addEventListener("click", () => {
            navLinks.classList.toggle("active");
        });
    }

    const libraryMap = document.getElementById("libraryMap");
    if (libraryMap) {
        if (typeof L === "undefined") {
            // Η Leaflet δεν φορτώθηκε (π.χ. χωρίς internet): εμφανίζουμε μήνυμα αντί για κενό χώρο
            libraryMap.textContent = "Ο χάρτης δεν μπόρεσε να φορτωθεί. Ελέγξτε τη σύνδεσή σας στο internet.";
            libraryMap.style.padding = "1rem";
        } else {
            const lat = 35.3387;
            const lng = 25.1442;
            const map = L.map(libraryMap).setView([lat, lng], 15);

            L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
                maxZoom: 19,
                attribution: "&copy; OpenStreetMap contributors"
            }).addTo(map);

            L.marker([lat, lng]).addTo(map)
                .bindPopup("<b>Δημοτική Βιβλιοθήκη</b><br>Οδός Βιβλιοθήκης 12")
                .openPopup();

            // Σωστός υπολογισμός μεγέθους αφού φορτώσει πλήρως η σελίδα
            window.addEventListener("load", () => map.invalidateSize());
        }
    }

    // Validation για Εγγραφή
    
    const registerForm = document.getElementById("registerForm");
    if (registerForm) {
        registerForm.addEventListener("submit", (e) => {
            let valid = true;
            document.querySelectorAll(".error-msg").forEach(el => el.textContent = "");

            const username = document.getElementById("username").value.trim();
            const email = document.getElementById("email").value.trim();
            const password = document.getElementById("password").value;
            const role = document.getElementById("role_id").value;
            const regCode = document.getElementById("reg_code").value.trim();

            if (username.length < 5) {
                document.getElementById("usernameError").textContent = "Το username πρέπει να έχει τουλάχιστον 5 χαρακτήρες.";
                valid = false;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                document.getElementById("emailError").textContent = "Εισάγετε έγκυρο email.";
                valid = false;
            }
            if (password.length < 8) {
                document.getElementById("passwordError").textContent = "Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.";
                valid = false;
            }
            if (!role) {
                document.getElementById("roleError").textContent = "Επιλέξτε ρόλο.";
                valid = false;
            }
            if (!regCode) {
                document.getElementById("codeError").textContent = "Συμπληρώστε τον ειδικό κωδικό εγγραφής.";
                valid = false;
            }

            if (!valid) e.preventDefault();
        });
    }

    // Validation για Σύνδεση

    const loginForm = document.getElementById("loginForm");
    if (loginForm) {
        loginForm.addEventListener("submit", (e) => {
            let valid = true;
            document.querySelectorAll(".error-msg").forEach(el => el.textContent = "");

            const email = document.getElementById("email").value.trim();
            const password = document.getElementById("password").value;

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                document.getElementById("loginEmailError").textContent = "Εισάγετε έγκυρο email.";
                valid = false;
            }
            if (!password) {
                document.getElementById("loginPasswordError").textContent = "Εισάγετε τον κωδικό πρόσβασης.";
                valid = false;
            }

            if (!valid) e.preventDefault();
        });
    }
});