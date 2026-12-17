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
    <link rel="stylesheet" href="local-css/etusivu.css">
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
    <section id="content">

      <div class="tervetuloa-title" id="tervetuloa-title">
        <h2>Tervetuloa Kalevala Kinoon, <?php echo htmlspecialchars($firstname); ?>!</h2>

        <!-- <div class="php-profiili">-->
        <!-- <a class="profiili-nappi" href="../07-kirjautuminen/profiili.php">Siirry profiiliin</a>
    
            <form action="../07-kirjautuminen/logout.php" method="POST" style="display:inline;">
             <button class="profiili-nappi" type="submit">Kirjaudu ulos profiilista</button>
            </form>
            </div>-->
       </div>


        <div class="top-films-container">
            <div class="top-films-title" id="top-films-title">
            <h1>Suosituimmat elokuvat</h1>
            </div>
            <div class="top-films">
            <div class="slide">
            <img src="../../resources/images/movies/movie1.png" width="16%" alt="movie1">
            <img src="../../resources/images/movies/movie2.png" width="16%" alt="movie2">
            <img src="../../resources/images/movies/movie3.png" width="16%" alt="movie3">
            <img src="../../resources/images/movies/movie4.png" width="16%" alt="movie4">
            <img src="../../resources/images/movies/movie5.png" width="16%" alt="movie5">
            <img src="../../resources/images/movies/movie6.png" width="16%" alt="movie6">
            </div>
            </div>
            <button class="carousel-btn prev-btn" onclick="changeSlide(-1)">&#10094;</button>
            <button class="carousel-btn next-btn" onclick="changeSlide(1)">&#10095;</button>
        </div>
        <div class="news-container">
            <div class="news-title" id="news-title">
            <h1>Ajankohtaista</h1>
            </div>
            <div class="news">
                <div class="news-pictures1">
                    <img src="../../resources/images/events/event1.png" width="80%" alt="event1">
                    <h2>Koe hyytäviä hetkiä Halloween tapahtumassa!</h2>
                </div>
                <div class="news-pictures2">
                    <img src="../../resources/images/events/event2.png" width="80%" alt="event2">
                    <h2>Tule ohjaamaan ja suunnittelemaan elokuvia!</h2>
                </div>
                <div class="news-pictures3">
                    <img src="../../resources/images/events/event3.png" width="80%" alt="event3">
                    <h2>Kalevalakinon ulkoilmaelokuvat 2025 kesällä</h2>
                </div>
            </div>
        </div>

    </section>


    <!--Footer-->
<?php include '../../includes/footer.php'; ?>

  

    <!--JavaScript-->
    <script src="../../resources/javascript/javascript-shared.js" defer></script>

</body>
</html>
