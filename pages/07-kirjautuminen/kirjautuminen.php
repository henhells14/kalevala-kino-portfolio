<?php
session_start(); // Mahdollistaa istunnon käytön (esim. käyttäjän muistiin)

$servername = "localhost";
$username = "root"; //MAMP
$password = "root";  //MAMP
$dbname = "kalevalakino_portfolio"; //oma local hydocs

// Yhteys
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Yhteys epäonnistui: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars($_POST["email"]);
    $password = $_POST["password"];

    // Etsitään käyttäjä sähköpostilla
    $stmt = $conn->prepare("SELECT id, firstname, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    // Tarkistetaan löytyikö käyttäjä
    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $firstname, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            // ✅ Oikea salasana: tallennetaan istuntotiedot
            $_SESSION["user_id"] = $id;
            $_SESSION["firstname"] = $firstname;

            // Ohjataan käyttäjä omalle sivulle
            header("Location: ../01-etusivu/etusivu.php");
            exit();
        } else {
            $message = "<p class='error'>Väärä sähköposti tai salasana.</p>";
        }
    } else {
        // Tarkistetaan salasana silti keksittyä tiivistettä vasten, jotta vastaus kestää
        // yhtä kauan kuin väärällä salasanalla. Muuten vastausaika paljastaisi, onko tili olemassa.
        password_verify($password, '$2y$10$eaB35t0jJO2JRPxwgmOr.OK5kPAxV.LgtVWljvCzl2q82DS39e1MG');
        $message = "<p class='error'>Väärä sähköposti tai salasana.</p>";
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirjaudu sisään</title>
    <link rel="stylesheet" href="../../pages/07-kirjautuminen/kirjautuminen.css">
    <link rel="stylesheet" href="../../resources/css/styles.css">
     <!--Google Fonts: Pirata One ja Roboto-->
     <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
     <link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!--Favicon iconi selaimeen-->
    <link rel="apple-touch-icon" sizes="180x180" href="../../resources/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../../resources/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../../resources/favicon-16x16.png">
    <link rel="manifest" href="../../resources/site.webmanifest">      

</head>
<body>

  <header class="main-header">

    <!--Side-navi-->
            <nav class="side-nav">
                <button class="dropbtn"><i class="menu-icon"></i></button>
                <div class="side-nav-content">
                    <a href="../../pages/01-etusivu/etusivu.php">Etusivu</a>
                    <a href="../../pages/02-elokuvat/varaus.php">Elokuvat</a>
                    <a href="../../pages/03-elokuvawiki/elokuvawiki.php">Elokuvawiki</a>
                    <a href="../../pages/04-elokuvakerho/elokuvakerho.php">Elokuvakerho</a>
                    <a href="../../pages/05-tietoameista/tietoameista.php">Tietoa meistä</a>
                    <a href="../../pages/06-rekisteroityminen/rekisteroityminen.php">Rekisteröidy</a>
                </div>
            </nav>
    
    <!--Logo ja otsikko-->
                <a href="../../index.html">
                    <div class="container-logo-header">
                        <i class="logo-header"></i>
                    </div>
                </a>
            
    <!--Top-navi-->
    <nav class="top-nav">
        <div class="top-nav-left">
            <a href="../../pages/01-etusivu/etusivu.php" class="nav-link">Etusivu</a>
            <a href="../../pages/02-elokuvat/varaus.php" class="nav-link">Elokuvat</a>
            <a href="../../pages/03-elokuvawiki/elokuvawiki.php" class="nav-link">Elokuvawiki</a>
            <a href="../../pages/04-elokuvakerho/elokuvakerho.php" class="nav-link">Elokuvakerho</a>
            <a href="../../pages/05-tietoameista/tietoameista.php" class="nav-link">Tietoa meistä</a>
        </div>
        <div class="top-nav-right">
            <input class="nav-searchbar" type="text" id="nav-searchBar" placeholder="Haku sivulta.."><ul id="resultsList"></ul>
            <a href="kirjautuminen.php" class="nav-link">Kirjaudu</a>
            <a href="../../pages/06-rekisteroityminen/rekisteroityminen.php" class="nav-link">Rekisteröidy</a>
        </div>
    </nav>
</header>


    <main>

      <div class="register-container" id="register-container">
        
        <form method="POST" action="kirjautuminen.php">
            <h1>Kirjaudu sisään</h1>
          
            <div class="user-details">
              <div class="input-box">
                <span class="details">Sähköposti</span>
                <input type="email" name="email" placeholder="Anna sähköpostiosoite" required>
              </div>
              <div class="input-box">
                <span class="details">Salasana</span>
                <input type="password" name="password" placeholder="Syötä salasana" required>
              </div>
            </div>
          
            <?php if (!empty($message)) echo $message; ?>

            <div class="button">
              <input type="submit" value="Sisään">
            </div>
          </form>
          
        </div>
            
         
    </main>




      <!--Footer-->
    <footer>
        <section class="footer-content-section">
            <div class="container">
                <div class="footer-content">
                    <!-- Yhteystiedot -->
                    <div class="footer-contact">
                        <h3>Yhteystiedot:</h3>
                        <p>Käyntiosoite:<br><br> Taitotalo, Valimotie 8<br> 00380 Helsinki</p>
                        <p>Puh. 045 xxxxxxx</p>
                        <p>Teatteri ja baari avoinna:<br> Ma-to 16-22<br> Pe 16-22<br> La 11-24<br> Su 12-21</p>
                        <p>Teatteripäällikkö<br> Arkisin klo 10-16: 045-xxxxxx</p>
                    </div>
                    <!-- Logo -->
                    <div class="footer-logo">
                        <img src="../../resources/images/LOGO-Kalevala-Engrave-modified.png" alt="Kalevala Kino logo" width="75%" height="75%">
                    </div>
                    <!-- Uutiskirje ja some -->
                    <div class="footer-news-social">
                        <h3>Tilaa uutiskirje</h3>
                        <input type="email" placeholder="Syötä sähköpostiosoite">
                        <button>Lähetä</button>

                        <h3>Löydät meidät somesta</h3>
                        <div class="social-icons">
                            <a href="#"><img src="../../resources/images/instagram.png" alt="Instagram"></a>
                            <a href="#"><img src="../../resources/images/facebook.png" alt="Facebook"></a>
                            <a href="#"><img src="../../resources/images/linkedin.png" alt="LinkedIn"></a>
                            <a href="#"><img src="../../resources/images/youtube.png" alt="YouTube"></a>
                            <a href="#"><img src="../../resources/images/tiktok.png" alt="TikTok"></a>
                            <a href="#"><img src="../../resources/images/pinterest.png" alt="Pinterest"></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>© 2022 Kalevala Kino. All Rights Reserved.</p>
                <p><a href="#">Privacy Policy</a> | <a href="#">Terms of Use</a></p>
                </div>
        </section>
    </footer>

    <!--JavaScript-->
    <script src="../../resources/javascript/javascript-shared.js" defer></script>
    
    
</body>
</html>
