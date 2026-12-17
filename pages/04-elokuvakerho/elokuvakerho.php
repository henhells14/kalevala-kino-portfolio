<?php
session_start();

// Jos käyttäjä ei ole kirjautunut, ohjataan kirjautumissivulle
if (!isset($_SESSION["user_id"])) {
    header("Location: ../07-kirjautuminen/kirjautuminen.php");
    exit();
}

// Haetaan etunimi istunnosta
$firstname = $_SESSION["firstname"];
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalevala Kino - Etusivu</title>
    <link rel="stylesheet" href="../../pages/04-elokuvakerho/elokuvakerho.css">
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

<?php include '../../includes/header.php'; ?>

<!--Sisältö-->
     <div class="otsikko" id="otsikko">
        <h1>Olet <?php echo htmlspecialchars($firstname); ?> Elokuvakerhon jäsen</h1>
    </div>
        
        <div class="kerho-container">
            <div class="esittely-otsikko">
                <p>Tervetuloa Kalevala Kinon Elokuvakerhoon!</p>
            </div>
            <div class="esittely">
        <p>
            Olet nyt jäsenenä Kalevala Kinon elokuvakerhossa. Saat käyttöösi
            lukuisia etuja, kuten ensisijaisen varausmahdollisuuden uusiin näytöksiin, 
            mahdollisuuden vaikuttaa teatterin valikoimaan ja kuukausittaisen yllätyslahjan.
            Onneksi olkoon ja tervetuloa!!
        </p>
    </div>
      

  
    <div class="slider-wrapper">
        <div class="slider">
            <img id="slide-1" src="../../resources/images/kerho1.png" alt="kerho1">
            <img id="slide-2" src="../../resources/images/kerho2.png" alt="kerho2">
            <img id="slide-3" src="../../resources/images/LOGO-Kalevala-Engrave.png" alt="logo1"> 
    
            
        

            <div class="slider-nav">
                <a href="#slide-1"></a>
                <a href="#slide-2"></a>
                <a href="#slide-3"></a>
            
            </div>
            </div>
        </div>
    </div>

      <!-- Elokuvaraati-osio alkaa tästä -->
    <section class="elokuvaraati">
        <h2>Elokuvaraati</h2>
        <div class="raati-container" id="elokuvaraati">
            <div class="raati-jasen">
                <img src="../../resources/images/jasen1.png" alt="Jäsen 1">
                <p>Jäsen 1: Elokuvaraadin jäsen.</p>
            </div>
            <div class="raati-jasen">
                <img src="../../resources/images/jasen2.jpg" alt="Jäsen 2">
                <p>Jäsen 2: Elokuvaraadin jäsen.</p>
            </div>
            <div class="raati-jasen">
                <img src="../../resources/images/jasen3.png" alt="Jäsen 3">
                <p>Jäsen 3: Elokuvaraadin jäsen.</p>
            </div>
            <div class="raati-jasen">
                <img src="../../resources/images/jasen4.png" alt="Jäsen 4">
                <p>Jäsen 4: Elokuvaraadin jäsen.</p>
            </div>
        </div>
    </section>


 <!--Footer-->
<?php include '../../includes/footer.php'; ?>

  

    <!--JavaScript-->
    <script src="../../resources/javascript/javascript-shared.js" defer></script>

</body>
</html>