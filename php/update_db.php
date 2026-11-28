<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "uhambo_voyages";

$conn = mysqli_connect($host, $user, $password, $db);

if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

$sql = "ALTER TABLE reservations ADD COLUMN nom VARCHAR(100) NULL AFTER user_id, ADD COLUMN prenom VARCHAR(100) NULL AFTER nom;";

if (mysqli_query($conn, $sql)) {
    echo "Colonnes nom et prenom ajoutees avec succes.\n";
} else {
    echo "Erreur (il est possible qu'elles existent dejà) : " . mysqli_error($conn) . "\n";
}
?>
