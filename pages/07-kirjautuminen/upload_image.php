<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: kirjautuminen.php");
    exit();
}

// Tietokantayhteys:
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "kalevalakino_portfolio";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Yhteys epäonnistui: " . $conn->connect_error);
}

$userId = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["profile_image"])) {
    $targetDir = "../../uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true); // Luo kansio jos ei ole
    }

    $fileName = basename($_FILES["profile_image"]["name"]);
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    // kysytään php:tä, mitä tiedosto sisältää oikeasti
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES["profile_image"]["tmp_name"]);

    if (in_array($fileExt, $allowedTypes) && in_array($mime, ['image/png', 'image/jpeg', 'image/gif'])) {
        $newFileName = "profile_" . $userId . "." . $fileExt;
        $targetFile = $targetDir . $newFileName;

        if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFile)) {
            $relativePath = "uploads/" . $newFileName;

            $stmt = $conn->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
            $stmt->bind_param("si", $relativePath, $userId);
            $stmt->execute();
            $stmt->close();
            $conn->close();

            header("Location: profiili.php");
            exit();
        } else {
        $_SESSION['virhe'] = "Virhe ladattaessa, kokeile uudelleen";
        header("Location: profiili.php");
        exit();
        }
    } else {
        $_SESSION['virhe'] = "Vain kuvatiedostot (JPG, PNG, GIF) sallitaan.";
        header("Location: profiili.php");
        exit();
    }
}
?>
