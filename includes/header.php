<!-- header.php -->

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION["user_id"]);
?>


<header class="main-header">

    <!-- Side-navi -->
    <nav class="side-nav">
        <button class="dropbtn"><i class="menu-icon"></i></button>
        <div class="side-nav-content">
            <a href="../01-etusivu/etusivu.php">Etusivu</a>
            <a href="../02-elokuvat/varaus.php">Elokuvat</a>
            <a href="../03-elokuvawiki/elokuvawiki.php">Elokuvawiki</a>
            <a href="../04-elokuvakerho/elokuvakerho.php">Elokuvakerho</a>
            <a href="../05-tietoameista/tietoameista.php">Tietoa meistä</a>
            <a href="../06-rekisteroityminen/rekisteroityminen.php">Rekisteröidy</a>
        </div>
    </nav>

    <!-- Headerin logo -->
    <a href="../../index.html">
        <div class="container-logo-header">
            <i class="logo-header"></i>
        </div>
    </a>
    
    <!-- Top-navi -->
    <nav class="top-nav">
        <div class="top-nav-left">
            <a href="../01-etusivu/etusivu.php" class="nav-link">Etusivu</a>
            <a href="../02-elokuvat/varaus.php" class="nav-link">Elokuvat</a>
            <a href="../03-elokuvawiki/elokuvawiki.php" class="nav-link">Elokuvawiki</a>
            <a href="../04-elokuvakerho/elokuvakerho.php" class="nav-link">Elokuvakerho</a>
            <a href="../05-tietoameista/tietoameista.php" class="nav-link">Tietoa meistä</a>
            <a href="../07-kirjautuminen/profiili.php" class="nav-link">Oma profiili</a>
        </div>
 <div class="top-nav-right">
        <input class="nav-searchbar" type="text" id="nav-searchBar" placeholder="Haku sivulta..">
        <ul id="resultsList"></ul>

        <?php if ($isLoggedIn): ?>
        <span class="nav-link">Tervetuloa, <?php echo htmlspecialchars($_SESSION['firstname'] ?? 'käyttäjä'); ?>!</span>
        <form action="../../pages/07-kirjautuminen/logout.php" method="POST" style="display:inline;">
            <button type="submit" class="nav-link" style="background:#ffde9c;border:none;color:inherit;cursor:pointer;padding: 6px;">Kirjaudu ulos</button>
        </form>
        <?php else: ?>
        <a href="../../pages/07-kirjautuminen/kirjautuminen.php" class="nav-link">Kirjaudu</a>
        <a href="../../pages/06-rekisteroityminen/rekisteroityminen.php" class="nav-link">Rekisteröidy</a>
    <?php endif; ?>
</div>

    </nav>

</header>
