<?php
include "config.php"; // session_start() est déjà dans config.php

if (isset($_POST['nom']) && isset($_POST['prenom']) && isset($_POST['email']) && isset($_POST['password'])) {
    
    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $prenom = mysqli_real_escape_string($conn, $_POST['prenom']);
    $age = (int)$_POST['age'];
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Vérifier si l'email existe déjà
    $check_sql = "SELECT id FROM users WHERE email='$email'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        echo "Cette adresse email est déjà utilisée.";
    } else {
        $sql = "INSERT INTO users(nom, prenom, age, email, password)
                VALUES('$nom', '$prenom', $age, '$email', '$password')";

        if (mysqli_query($conn, $sql)) {
            // Connecter l'utilisateur automatiquement après inscription
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            $_SESSION['user_prenom'] = $prenom;
            $_SESSION['user_nom'] = $nom;
            $_SESSION['user_email'] = $email;

            // Rediriger vers l'accueil
            header("Location: ../index.html");
            exit;
        } else {
            echo "Erreur lors de l'inscription : " . mysqli_error($conn);
        }
    }
} else {
    echo "Veuillez remplir tous les champs.";
}
?>