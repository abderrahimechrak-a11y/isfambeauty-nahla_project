<?php
include 'db.php'; // Connexion à la base

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer et sécuriser les données du formulaire
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $gmail = mysqli_real_escape_string($conn, $_POST['gmail']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Vérifier si le Gmail existe déjà
    $check = "SELECT * FROM customer WHERE gmail='$gmail'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "Gmail déjà utilisé!";
    } else {
        // Générer un code unique pour l’activation
        $verification_code = md5(rand());

        // Insérer le nouvel utilisateur
        $insert = "INSERT INTO customer (first_name, last_name, gmail, password, verification_code) 
                   VALUES ('$first_name', '$last_name', '$gmail', '$password', '$verification_code')";
        if (mysqli_query($conn, $insert)) {
            // Préparer l’email
            $subject = "Activate Your ISFAMB Account";
            $message = "
                <h3>We have sent an email to $gmail, please click the link below to verify your account.</h3>
                <a href='http://localhost/typescript/activate.php?code=$verification_code'>Activate Your Account</a>
            ";
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= "From: noreply@isfamb.com" . "\r\n";

            // Envoyer l’email
            mail($gmail, $subject, $message, $headers);

            // Message à l’utilisateur
            echo "We have sent an email to $gmail, please click the link included to verify your email address.";
        } else {
            echo "Erreur: " . mysqli_error($conn);
        }
    }
}

mysqli_close($conn);
?>

