<?php
// Dit bestand toont de persoonlijke startpagina en de huidige locatie van de gebruiker.

session_start();
require_once('../database/db.php');

if (isset($_SESSION['loggedInWerkgever']) OR isset($_SESSION['loggedInWerknemer']) OR isset($_SESSION['loggedInChauffeur']) OR isset($_SESSION['loggedInLeverancier'])) {
    $login_succesful = 'yes';
    } else {
        $login_succesful = 'no';
    }
// checkt of de login is gelukt zoniet wordt de gebruiker terug gestuurt naar de login pagina
if ($login_succesful == 'no') {
    header("location: login.php");
    die();
}

$user_id = $_SESSION['loggedInWerkgever'] ?? $_SESSION['loggedInWerknemer'] ?? $_SESSION['loggedInChauffeur'] ?? $_SESSION['loggedInLeverancier'];

// haalt alle benodigde informatie uit de database aan de hand van  de user id
$user = $pdo->prepare('SELECT voornaam, achternaam, persoon, location FROM users WHERE user_id = :user_id');
$user->execute([':user_id' => $user_id]);
$user = $user->fetch();

// als de gebruiker geen locatie heeft gekozen word er opgeslagen dat die niet op locatie is
$current_location = $user['location'] ?? 'Niet op locatie';
$is_checked_in = $current_location !== 'Niet op locatie';
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Afvalzorg</title>
    <script src="../js_code/script.js" defer></script>
    <link rel="stylesheet" href="../css_code/style.css">
</head>

<body id="body">
    <header class="navbar">
        <a class="brand" href="home.php">Afvalzorg <span>Portal</span></a>
        <nav>
            <a class="active" href="home.php">Home</a>
            <a href="instructie.php">Locatie</a>
            <!-- als de gebruiker als werkgever is ingelogd is deze knop te zien -->
            <?php if (isset($_SESSION['loggedInWerkgever'])) { ?>
                <a href="admin_overview_page.php">Admin</a>
            <?php } ?>
            <a href="logout.php">Uitloggen</a>
        </nav>
        <div id="languageSwitcher" class="dropdown language-switcher">
            <button class="dropbtn" type="button">Taal</button>
            <div class="dropdown-content">
                <button id="btnNl" type="button">Nederlands</button>
                <button id="btnDe" type="button">Deutsch</button>
                <button id="btnEn" type="button">English</button>
            </div>
        </div>
    </header>

    <main class="page-shell home-shell">
        <section class="welcome-panel">
            <div>
                <span class="eyebrow">Persoonlijk dashboard</span>
                <h1>Welkom, <?= htmlspecialchars($user['voornaam'] ?? 'gebruiker') ?></h1>
                <p>Bekijk je actuele status en ga snel naar de juiste locatie of je uitcheckpagina.</p>
            </div>
            <div class="status-badge <?= $is_checked_in ? 'checked-in' : 'checked-out' ?>">
                <span class="status-dot"></span>
                <?= $is_checked_in ? 'Ingecheckt' : 'Niet ingecheckt' ?>
            </div>
        </section>

        <section class="dashboard-grid">
            <article class="status-card">
                <span class="card-label">Huidige locatie</span>
                <h2><?= htmlspecialchars($current_location) ?></h2>
                <p>
                    <?= $is_checked_in
                        ? 'Je bent momenteel aanwezig op deze locatie.'
                        : 'Kies een locatie en voltooi de veiligheidsinstructie.' ?>
                </p>
                <a class="primary-action" href="instructie.php">
                    <?= $is_checked_in ? 'Locatie bekijken' : 'Kies een locatie' ?>
                </a>
            </article>

            <article class="info-card">
                <span class="card-label">Jouw profiel</span>
                <h2><?= htmlspecialchars(($user['voornaam'] ?? '') . ' ' . ($user['achternaam'] ?? '')) ?></h2>
                <dl>
                    <div><dt>Rol</dt><dd><?= htmlspecialchars($user['persoon'] ?? '-') ?></dd></div>
                    <div><dt>Status</dt><dd><?= $is_checked_in ? 'Aanwezig' : 'Afwezig' ?></dd></div>
                </dl>
            </article>
        </section>
    </main>

    <img class="logo-image" src="../images/afvalzorg_logo.png" alt="Afvalzorg logo">
</body>

</html>