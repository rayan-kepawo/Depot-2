<?php

include "config.php";

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$age = $_POST['age'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO users(nom,prenom,age,email,password)
VALUES('$nom','$prenom','$age','$email','$password')";

if(mysqli_query($conn,$sql)){
echo "Inscription réussie";
}else{
echo "Erreur : ".mysqli_error($conn);
}

?>