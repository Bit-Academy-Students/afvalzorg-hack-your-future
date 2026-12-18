<?php
// Dit bestand toont het beheerdersdashboard en verwerkt acties voor gebruikers en locaties.

session_start();
require_once("../database/db.php");
require_once("location_image_helper.php");

if (!isset($_SESSION['loggedInWerkgever'])) {
    ?>
    <H1>U heeft geen toegang tot deze pagina!</H1>
    <?php
    ?>
    <a href="home.php">terug naar startpagina</a> 
    <?php
    die();
}

$userid = $_SESSION['loggedInWerkgever'];
// haalt alle informatie op die nodig is voor de tabellen
$account_info = $pdo->query('SELECT * FROM users ORDER BY user_id')->fetchAll();
$locations = $pdo->query('SELECT * FROM locations ORDER BY location')->fetchAll();
$inchecklist = $pdo->query('SELECT * FROM check_logs ORDER BY created_at DESC')->fetchAll();


if (isset($_POST['aanpassen'])) {
    $_SESSION['location_id'] = $_POST['location_id'];
    header("location: edit_locations.php");
    exit();
}

if (isset($_POST['delete'])) {
    $location_image = $pdo->prepare('SELECT image_url FROM locations WHERE locationid = :id');
    $location_image->bindParam('id', $_POST['location_id']);
    $location_image->execute();
    $image_url = $location_image->fetchColumn();
    // de deleting query, hier word de locatie ook echt gedelete
    $location_delete = $pdo->prepare('DELETE FROM `locations` where locationid = :id');
    $location_delete->bindParam('id', $_POST['location_id']);
    $location_delete->execute();
    deleteLocationImage($image_url);
    //refreshes de site
    header("location: admin_overview_page.php");
}

if (isset($_POST['change_user_account'])) {
    $_SESSION['user_id'] = $_POST['user_id'];
    header("location: edit_user.php");
    exit();
}

if (isset($_POST['delete_account'])) {
    $_SESSION['user_id'] = $_POST['user_id'];
    header("location: confirm.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin dashboard</title>
    <script src="../js_code/script.js" defer></script>
    <link rel="stylesheet" href="../css_code/admin.css">
</head>
<body>
    <div class="navbar">
        <a class="brand" href="home.php">Afvalzorg <span>Admin</span></a>
        <nav>
            <a href="home.php">Home</a>
            <a class="active" href="admin_overview_page.php">Dashboard</a>
            <a href="instructie.php">Locaties</a>
            <a href="logout.php">Uitloggen</a>
        </nav>
    </div>

    <main class="dashboard">
        <header class="dashboard-header">
            <div>
                <span class="eyebrow">Beheeromgeving</span>
                <h1>Welkom terug</h1>
                <p>Beheer gebruikers, locaties en aanwezigheid vanaf één overzicht.</p>
            </div>
        </header>
        
        <section class="stats" aria-label="Statistieken">
            <article><span>Gebruikers</span><strong><?= count($account_info) ?></strong></article>
            <article><span>Locaties</span><strong><?= count($locations) ?></strong></article>
            <article><span>Activiteiten</span><strong><?= count($inchecklist) ?></strong></article>
        </section>
        
        <section class="panel">
            <div class="panel-header">
                <div><span class="eyebrow">Team</span><h2>Gebruikers</h2></div>
                <a class="secondary-button" href="account_toevoegen_admin.php">Gebruiker toevoegen</a>
            </div>
            <div class="table-wrap">
                <!-- gebruikers tabel -->
                <table>
                    <thead>
                        <tr><th>Gebruiker</th><th>Rol</th><th>Locatie</th><th>Acties</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($account_info as $account) { ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($account['voornaam'] . ' ' . $account['achternaam']) ?></strong>
                                <small>#<?= $account['user_id'] ?></small>
                            </td>
                            <td><span class="role"><?= htmlspecialchars($account['persoon']) ?></span></td>
                            <td><?= htmlspecialchars($account['location']) ?></td>
                            <td>
                                <form method="post" class="actions">
                                    <input type="hidden" name="user_id" value="<?= $account['user_id'] ?>">
                                    <button class="edit-button" type="submit" name="change_user_account">Aanpassen</button>
                                    <button class="delete-button" type="submit" name="delete_account">Verwijderen</button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
        
        <!-- locatie overzicht kaarten -->
        <section class="panel">
            <div class="panel-header">
                <div><span class="eyebrow">Sites</span><h2>Locaties</h2></div>
                <a class="primary-button" href="location_add.php">+ Locatie toevoegen</a>
            </div>
            <div class="location-cards">
                <?php foreach ($locations as $location) { ?>
                    <article class="location-card">
                        <?php if (!empty($location['image_url'])) { ?>
                            <img src="<?= htmlspecialchars($location['image_url']) ?>" alt="Ingang van <?= htmlspecialchars($location['location']) ?>">
                        <?php } else { ?>
                            <div class="image-placeholder">Geen foto</div>
                        <?php } ?>
                        <div class="location-card-body">
                            <span class="location-id">Locatie #<?= $location['locationid'] ?></span>
                            <h3><?= htmlspecialchars($location['location']) ?></h3>
                            <p><?= htmlspecialchars($location['safety_instructions']) ?></p>
                            <form method="post" class="actions">
                                <input type="hidden" name="location_id" value="<?= $location['locationid'] ?>">
                                <button class="edit-button" type="submit" name="aanpassen">Aanpassen</button>
                                <button class="delete-button" type="submit" name="delete">Verwijderen</button>
                            </form>
                        </div>
                    </article>
                <?php } ?>
            </div>
        </section>

        <section class="panel">
            <!-- incheck lijst, waar en wanneer wie is ingechecked -->
            <div class="panel-header">
                <div><span class="eyebrow">Logboek</span><h2>Recente activiteiten</h2></div>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Gebruiker</th><th>Actie</th><th>Locatie</th><th>Tijdstip</th></tr></thead>
                    <tbody>
                        <?php foreach ($inchecklist as $entry) { ?>
                            <tr>
                                <td>#<?= $entry['user_id'] ?></td>
                                <td><span class="activity <?= $entry['action'] ?>"><?= htmlspecialchars($entry['action']) ?></span></td>
                                <td><?= htmlspecialchars($entry['location']) ?></td>
                                <td><?= htmlspecialchars($entry['created_at']) ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>