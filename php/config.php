<?php

$host = "localhost";
$user = "root";
$password = "";
$db = "uhambo_voyages";

$conn = mysqli_connect($host,$user,$password,$db);

if(!$conn){
die("Erreur connexion : ".mysqli_connect_error());
}

?
