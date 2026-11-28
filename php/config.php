<?php
$host = getenv('DB_HOST') ?: 'localhost';
$port = (int)(getenv('DB_PORT') ?: 3306);
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$db   = getenv('DB_NAME') ?: 'uhambo_voyages';

$conn = mysqli_init();
if (!$conn) {
    die('Erreur d initialisation MySQLi.');
}

// Active SSL si la connexion passe par Aiven (hôte hors localhost)
if ($host !== 'localhost' && $host !== '127.0.0.1') {
    mysqli_ssl_set($conn, null, null, null, null, null);
    $flags = MYSQLI_CLIENT_SSL;
} else {
    $flags = 0;
}

if (!mysqli_real_connect($conn, $host, $user, $pass, $db, $port, null, $flags)) {
    die('Erreur de connexion MySQL : ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
?>
