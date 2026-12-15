<?php

session_start();
require_once("../database/db.php");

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

$account_info = $pdo->query('SELECT * FROM users');
$account_info->execute();

$locations = $pdo->query('SELECT * FROM locations');
$locations->execute();

$inchecklist = $pdo->query('SELECT * FROM check_logs');
$inchecklist->execute();

if (isset($_POST['aanpassen'])) {
    $_SESSION['location_id'] = $_POST['location_id'];
    header("location: edit_locations.php");
    exit();
}

if (isset($_POST['delete'])) {
    $location_delete = $pdo->prepare('DELETE FROM `locations` where locationid = :id');
    $location_delete->bindParam('id', $_POST['location_id']);
    $location_delete->execute();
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
}

?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="../js_code/script.js" defer></script>
    <link rel="stylesheet" href="../css_code/style.css">
    <link rel="stylesheet" href="../css_code/admin.css">
</head>
<body>
    <div class="navbar">
        <a href="home.php" id="navbarbegin">home</a>
        <a href="Logout.php">Uitloggen</a>
        <?php if (isset($_SESSION['loggedInWerkgever'])) {?>
        <a href="admin_overview_page.php">admin page</a>
        <a href="instructie.php">instructie pagina</a>
        <?php } ?>
        <div class="dropdown">
            <button class="dropbtn">taal v
                <i class="fa fa-caret-down"></i>
            </button>
            <div class="dropdown-content">
                <button id="btnNl">nederlands</button>
                <button id="btnDe">deutsch</button>
                <button id="btnEn">english</button>
            </div>
        </div>
    </div>

</div>
<div class="row">
    <div class="column">
    <table>
        <h1>accounts en locaties</h1>
        <button onclick="window.location.href='account_toevoegen_admin.php'"> account toevoegen</button>
        <tr>
            <th>user id</th>
            <th>voornaam</th>
            <th>achternaam</th>
            <th>rol</th>
            <th>locatie</th>
        </tr>
        <?php foreach ($account_info as $A) {?>
        <tr>
            <td><?= $A['user_id'] ?></td>
            <td><?= $A['voornaam'] ?></td>
            <td><?= $A['achternaam'] ?></td>
            <td><?= $A['persoon'] ?></td>
            <td><?= $A['location'] ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="user_id" value="<?= $A['user_id'] ?>">
                    <input type="submit" name="change_user_account" value="aanpassen">
                    <input type = submit name="delete_account" value="delete">
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
    <div class="column">
        <table>
            <h1>locaties</h1>
            <button onclick="window.location.href='location_add.php'"> locatie toevoegen</button>
            <tr>
                <th>locatie id</th>
                <th>locatie naam</th>
                <th>veiligheids instructie</th>
                <th>acties</th>
            </tr>
            <?php
                foreach ($locations as $a) {?>
                    <tr>
                        <td><?= $a['locationid'] ?></td>
                        <td><?= $a['location'] ?> </td>
                        <td><?= $a['safety_instructions']?></td>
                        <td>
                        <form method="post">
                        <input type="hidden" name="location_id" value="<?= $a['locationid'] ?>">
                        <input type="submit" name="aanpassen" value="aanpassen">
                        <input type = submit name="delete" value="delete">
                        </td>
                        
                        </form>
            <?php } ?>
    </table>
    </div>
    <div class="column">
    <table>
        <h1>timestamps</h1>
        <tr>
            <th>id</th>
            <th>gebruiker id</th>
            <th>checkin/checkout</th>
            <th>tijdstip</th>
            <th>locatie</th>
        </tr>
        <?php
            foreach ($inchecklist as $a) {?>
                <tr>
                    <td><?= $a['id'] ?></td>
                    <td><?= $a['user_id'] ?></td>
                    <td><?= $a['action'] ?></td>
                    <td><?= $a['created_at'] ?></td>
                    <td><?= $a['location'] ?></td>
                </tr>
            <?php } ?>
    </table>
    </div>
</div>
<img class="logo-image" src="../images/afvalzorg_logo.png" alt="Logo">
</body>
</html>