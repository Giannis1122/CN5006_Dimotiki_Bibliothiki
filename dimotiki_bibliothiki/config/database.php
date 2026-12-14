<?php 
$host = 'localhost';
$databasename = 'dimotiki_bibliothiki';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$databasename;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    die("Σφάλμα σύνδεσης με την βάση δεδομένων: " . $e->getMessage());
}
