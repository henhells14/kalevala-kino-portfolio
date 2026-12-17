<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["user_id"])) {
    header("Location: kirjautuminen.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "kalevalakino_portfolio";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Yhteys epäonnistui: " . $conn->connect_error);
}

$user_id = $_SESSION["user_id"];
$sql = "SELECT firstname, lastname, email, profile_image FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elokuvakerho</title>
  
    <link rel="stylesheet" href="../../pages/07-kirjautuminen/profiili.css">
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

    <main>
  <div class="otsikko" id="otsikko">
    <h1>Kalevala profiili</h1>
  </div>

  <div class="profile-container" id="register-container">  
    <section class="profile-section">
      <h2>Tervetuloa, <?php echo htmlspecialchars($user["firstname"]); ?>!</h2>
    </section>

    <section class="profile-section">
      <h2>Lataa profiilikuva</h2>
      <form action="upload_image.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="profile_image" accept="image/*" required>
        <button class="button" type="submit">Lataa kuva</button>
        <?php if (!empty($_SESSION['virhe'])): ?>
        <p class="error"><?php echo htmlspecialchars($_SESSION['virhe']); ?></p>
        <?php unset($_SESSION['virhe']); ?>
      <?php endif; ?>

      </form>

      <?php if (!empty($user['profile_image'])): ?>
        <p>Kuvan polku: <?php echo htmlspecialchars($user['profile_image']); ?></p>
        <img class="profile-picture" src="../../<?php echo htmlspecialchars($user['profile_image']); ?>" alt="Profiilikuva">
      <?php endif; ?>
    </section>

    <section class="profile-section">
      <p><strong>Nimi:</strong> <?php echo htmlspecialchars($user["firstname"] . " " . $user["lastname"]); ?></p>
      <p><strong>Sähköposti:</strong> <?php echo htmlspecialchars($user["email"]); ?></p>
    </section>

    <section class="profile-section">
      <h2>Päivitä tietosi</h2>
      <form action="paivita.php" method="POST">
        <div class="user-details">
          <div class="input-box">
            <input type="text" name="firstname" value="<?php echo htmlspecialchars($user["firstname"]); ?>" required>
            <input type="text" name="lastname" value="<?php echo htmlspecialchars($user["lastname"]); ?>" required>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user["email"]); ?>" required>
          </div>
        </div>
        <button class="button" type="submit">Päivitä tiedot</button>
      </form>
    </section>

    <section class="profile-section">
        <h2>Kirjaudu ulos</h2>
        <form action="logout.php" method="POST">
            <button class="button" type="submit">Kirjaudu ulos</button>
      </form>
      <h2>Poista käyttäjätili</h2>
      <form action="poista.php" method="POST" onsubmit="return confirm('Haluatko varmasti poistaa tilisi?');">
            <button class="button" type="submit">Poista tili pysyvästi</button>
      </form>

     
    </section>
  </div>
</main>

   <?php include '../../includes/footer.php'; ?>
    
<!--Otetaan yhteinen javascript käyttöön-->
<script src="../../resources/javascript/javascript-shared.js" defer></script>

</body>
</html>
