<?php
include "config.php"; // session_start() est déjà dans config.php

if (isset($_POST['email']) && isset($_POST['password'])) {
    
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // On vérifie le mot de passe hashé OU le mot de passe en texte brut (pour les comptes de test)
        if (password_verify($password, $user['password']) || $password === $user['password']) {
            // Créer les variables de session utiles
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_prenom'] = $user['prenom'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_email'] = $user['email'];

            // Rediriger vers l'accueil
            header("Location: ../index.html");
            exit;
        } else {
            echo "Mot de passe incorrect.";
        }
    } else {
        echo "Aucun compte trouvé avec cette adresse email.";
    }
} else {
    echo "Veuillez remplir tous les champs.";
}
?>