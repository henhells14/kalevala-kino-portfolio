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
     <link rel="stylesheet" href="../../resources/css/styles.css">
    <link rel="stylesheet" href="local-css/elokuvawiki.css">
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
        <div class="elokuvawiki-title">
            <h1> <?php echo htmlspecialchars($firstname); ?>! Tässä Kalevala Kinon elokuvawiki</h1>
           
        </div>
        <div class="movie-searchbar-container" id="movie-searchbar-container">
            <div class="movie-searchbar-title">
                <h1>Elokuvawiki</h1>
            </div>
            <div class="movie-searchbar">
                <input id="movie-search" type="search" placeholder="Hae elokuvia..." list="search-suggestions" autocomplete="off" />
                <datalist id="search-suggestions"></datalist>
            </div>
        </div>

        <div class="search-result-container">
            <img src="" alt="movie cover" class="search-result-image">
            <div class="search-result-column">
                <div class="search-result-title" id="search-result-title"></div>
                <p class="search-result-text"></p>
            </div>
        </div>    
    </section>

 <!--Footer-->
<?php include '../../includes/footer.php'; ?>

  

    <!--JavaScript-->
    <script src="../../resources/javascript/javascript-shared.js" defer></script>

</body>
</html>