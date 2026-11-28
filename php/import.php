<?php
require __DIR__ . '/php/config.php';

$sqlFile = __DIR__ . '/database/uhambo_voyages.sql';
if (!file_exists($sqlFile)) {
    die('Fichier SQL introuvable.');
}

$sql = file_get_contents($sqlFile);
if (mysqli_multi_query($conn, $sql)) {
    do {
        if ($result = mysqli_store_result($conn)) {
            mysqli_free_result($result);
        }
    } while (mysqli_more_results($conn) && mysqli_next_result($conn));

    if (mysqli_errno($conn)) {
        die('Erreur SQL : ' . mysqli_error($conn));
    }
    echo 'Importation terminée avec succès.';
} else {
    die('Erreur lors de l execution : ' . mysqli_error($conn));
}
