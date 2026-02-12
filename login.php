<?php
session_start();

$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "isfamb_db";

$conn = new mysqli($servername, $username, $password, $dbname);
$error = "";

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $mdp = $_POST['mdp1'];

    $sql = "SELECT * FROM signup WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if ($mdp === $user['mdp1']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['prenom'] = $user['prenom'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Mot de passe incorrect.";
        }
    } else {
        $error = "Email non trouvé.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>ISFAMB Beauty | Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
  <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- TOP BANNER -->
<body>
    <div class="top-banner">
    <p>FREE SHIPPING ON ORDERS OVER 75$ </p>
    <p>FREE SHIPPING ON ORDERS OVER 75$ </p>
    <p>FREE SHIPPING ON ORDERS OVER 75$ </p>
    <p>FREE SHIPPING ON ORDERS OVER 75$ </p>
  </div>
      
    <section id="header" >
         <div>
            <ul class="left" >
                <li> <a  href="index.html" class="active">HOME</a></li>
                <li> <a  href="shopall.html"> SHOP ALL</a></li>
                <li> <a  href="story.html">STORY </a></li>
                </ul>
        </div>
            <div class="logo">ISFAMB</div>       
       <div>
            <ul class="right" >
                <li class="language-dropdown"> <a href="#"class="lang-icon" ><i class="fas fa-globe"></i></a>   <ul class="lang-menu">
        <li><a href="en/index.html">English</a></li>
            <li><a href="ar/index.html">العربية</a></li>
             </ul>
            </li>
                </li>
                <li> <a id="searchIcon"><i class="fas fa-search"></i></a></li>
                <li> <a href="login.html"> <i class="fas fa-user"></i></a></li>
                <li> <a  href="#" id="cartIcon"><i class="fas fa-shopping-cart"></i></a></li>
            </ul> 
    

        </div>
          

        
      <li style="position: relative;">
  <a href="#" id="cartIcon">
    
    <span id="cartCount">0</span> <!-- badge -->
  </a>
</li>
    </section>

<!-- MAIN LOGIN CARD -->
<main class="card">

  <div class="login-wrapper">

    <!-- LEFT -->
    <div class="login-left">
      <h2>Login</h2>
      <p>Please enter your e-mail and password:</p>

      <form action="login.php" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="mdp1" placeholder="Password" required>

        <button type="submit" class="login-btn">LOGIN</button>

        <p class="register-text">
          New customer?
          <a href="register.html">Register</a>
        </p>

        <?php if (!empty($error)) : ?>
          <p class="message_error"><?php echo $error; ?></p>
        <?php endif; ?>
      </form>
    </div>

    <!-- RIGHT -->
    <div class="login-right">
      <img src="Saves Sandra Teofilovic (@ufo971) has discovered on Designspiration.jpeg" alt="Login Image">
    </div>

  </div>

</main>

<!-- NEWSLETTER -->
<section class="newsletter">
  <h2>SIGN UP FOR UPDATES AND LATEST DROPS</h2>
  <p>Plus be the first to know about new product launches.</p>

  <form class="newsletter-form">
    <input type="email" placeholder="Your email" required>
    <button type="submit">→</button>
  </form>
</section>

<!-- FOOTER -->
<footer class="section-p1"> 
        <div class="col">
            <img src="F (1).png" width="200" height="200">
            <p> hello@isfambbeauty.com </p>
            
                <div class="icon">
                    <i class="fab fa-instagram"></i>  |         
                    <i class="fab fa-tiktok"></i>        
                    
                </div>
            </div>
        </div>
        <div class="col">
            <h4> about</h4>
            <a href="#"> about us </a>
            <a href="#"> delevery information </a>
            <a href="#"> privacy policy</a>
            <a href="#"> terms and conditions </a>
            <a href="#"> contact us </a>
        </div>
          <div class="col">
            <h4> my account</h4>
            <a href="#"> sign in </a>
            <a href="#"> view cart </a>
            <a href="#"> pmy wishlist</a>
            <a href="#"> track my order </a>
            <a href="#">help </a>


            <a href=" ," class="back-to-top">⬆</a>

<!-- en haut de ta page -->
<div id="top"></div>

    <div class="footer-bottom">
        <p>Copyright © 2025 - Isfamb Beauty And Cosmetics </p>
        <a href="#" class="scroll-top">↑</a>
    </div>
</body>
</html>
