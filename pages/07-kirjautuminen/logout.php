<?php
session_start();
session_destroy();
header("Location: kirjautuminen.php");
exit();
?>