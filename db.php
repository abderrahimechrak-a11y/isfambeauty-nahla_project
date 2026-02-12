<?php
$servername = "localhost";
$username = "root";       // par défaut XAMPP
$password = "";           // par défaut vide
$dbname = "isfamb_db";    // ta base

// Créer la connexion
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Vérifier la connexion
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}
?>
