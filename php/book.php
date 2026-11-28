<?php
include "config.php"; // connexion à la base, fonctions et session_start()

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    die("Vous devez être connecté pour réserver.");
}

$user_id = $_SESSION['user_id'];

// Vérifier si le formulaire est complet
if (isset($_POST['depart'], $_POST['destination'], $_POST['date'], $_POST['passagers'], $_POST['classe'])) {

    $destination_code = $_POST['destination'];
    $date_depart = mysqli_real_escape_string($conn, $_POST['date']);
    $passagers = (int)$_POST['passagers'];
    $classe = mysqli_real_escape_string($conn, $_POST['classe']);

    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';

    // Récupérer l'ID de la destination à partir de son code (ex: 'douala' -> 2)
    $destination_id = getDestinationId($destination_code);
    
    if (!$destination_id) {
        die("Erreur : Destination invalide.");
    }

    // Utiliser la fonction centralisée de config.php
    $result = addReservation($user_id, $destination_id, $classe, $date_depart, $passagers, $nom, $prenom);
    
    if ($result['success']) {
        echo "<div style='text-align:center; margin-top:100px; font-family:\"Outfit\", sans-serif;'>";
        echo "<div style='background:#f8f9fa; display:inline-block; padding:40px; border-radius:20px; box-shadow:0 10px 30px rgba(0,0,0,0.1);'>";
        echo "<i class='fa-solid fa-circle-check' style='font-size:4rem; color:#2ecc71; margin-bottom:20px;'></i>";
        echo "<h2 style='color:#0d1b2a; margin-top:0; margin-bottom:10px;'>Réservation Confirmée !</h2>";
        echo "<p style='color:#6c757d; margin-bottom:30px;'>" . htmlspecialchars($result['message']) . "</p>";
        
        echo "<div style='display:flex; justify-content:center; gap:20px;'>";
        echo "<a href='mes_reservations.php' style='text-decoration:none; padding:12px 25px; background:#ff4757; color:white; font-weight:600; border-radius:50px; transition:0.3s;'>Voir mes billets <i class='fa-solid fa-ticket'></i></a>";
        echo "<a href='../index.html' style='text-decoration:none; padding:12px 25px; background:#e9ecef; color:#0d1b2a; font-weight:600; border-radius:50px; transition:0.3s;'>Accueil</a>";
        echo "</div>";
        echo "</div>";
        echo "<!-- FontAwesome Injection for success icon --> <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>";
        echo "</div>";
    } else {
        echo "<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>";
        echo "<h2 style='color:red;'>" . htmlspecialchars($result['message']) . "</h2>";
        echo "<a href='javascript:history.back()'>Retour</a>";
        echo "</div>";
    }

} else {
    echo "Veuillez remplir tous les champs du formulaire.";
}
?>