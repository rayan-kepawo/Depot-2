<?php
// config.php

session_start(); // pour gérer les utilisateurs connectés

// --- 1️⃣ Connexion à la base de données ---
$host = "localhost";
$user = "root";
$password = "";
$db = "uhambo_voyages";

$conn = mysqli_connect($host, $user, $password, $db);

if (!$conn) {
    die("Erreur de connexion à la base de données : " . mysqli_connect_error());
}

// --- 2️⃣ Configuration globale ---
define('BUS_CAPACITY', 70); // nombre maximal de places par bus

// --- 3️⃣ Fonctions utiles ---

/**
 * Récupérer toutes les destinations
 */
function getDestinations() {
    global $conn;
    $sql = "SELECT * FROM destinations";
    $result = mysqli_query($conn, $sql);
    $destinations = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $destinations[] = $row;
    }
    return $destinations;
}

/**
 * Récupérer les offres pour une destination et une classe
 */
function getOffres($destination_id, $classe = 'classique') {
    global $conn;
    $sql = "SELECT * FROM offres 
            WHERE destination_id = $destination_id 
            AND classe = '$classe'";
    $result = mysqli_query($conn, $sql);
    $offres = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $offres[] = $row;
    }
    return $offres;
}

/**
 * Vérifier le nombre de places restantes pour un trajet donné
 */
function getPlacesRestantes($destination_id, $classe, $date_depart) {
    global $conn;
    
    $sql = "SELECT SUM(passagers) AS total FROM reservations 
            WHERE destination_id = $destination_id 
            AND classe = '$classe' 
            AND date_depart = '$date_depart'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $places_occupees = (int)$row['total'];
    
    $places_restantes = BUS_CAPACITY - $places_occupees;
    return $places_restantes;
}

/**
 * Ajouter une réservation
 */
function addReservation($user_id, $destination_id, $classe, $date_depart, $passagers, $nom = '', $prenom = '') {
    global $conn;

    // Vérifier les places disponibles
    $places_restantes = getPlacesRestantes($destination_id, $classe, $date_depart);
    if ($passagers > $places_restantes) {
        return [
            'success' => false,
            'message' => $places_restantes > 0
                        ? "Désolé, il ne reste que $places_restantes place(s) disponible(s)."
                        : "Désolé, ce bus est complet !"
        ];
    }

    $nom_safe = mysqli_real_escape_string($conn, $nom);
    $prenom_safe = mysqli_real_escape_string($conn, $prenom);

    // Insérer la réservation
    $sql = "INSERT INTO reservations (user_id, nom, prenom, destination_id, classe, date_depart, passagers)
            VALUES ($user_id, '$nom_safe', '$prenom_safe', $destination_id, '$classe', '$date_depart', $passagers)";
    
    if (mysqli_query($conn, $sql)) {
        return [
            'success' => true,
            'message' => "Réservation réussie ! Il reste maintenant " . ($places_restantes - $passagers) . " place(s)."
        ];
    } else {
        return [
            'success' => false,
            'message' => "Erreur lors de la réservation : " . mysqli_error($conn)
        ];
    }
}

/**
 * Récupérer l'ID d'une destination par son code ou nom
 */
function getDestinationId($code) {
    global $conn;
    $sql = "SELECT id FROM destinations WHERE code = '".mysqli_real_escape_string($conn, $code)."' LIMIT 1";
    $result = mysqli_query($conn, $sql);
    if ($row = mysqli_fetch_assoc($result)) {
        return $row['id'];
    }
    return null;
}
?>