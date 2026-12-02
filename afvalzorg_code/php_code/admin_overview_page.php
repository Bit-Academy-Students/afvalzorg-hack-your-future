<?php

session_start();
require_once("../database/db.php");

if (isset($_SESSION['loggedin']) && !empty($_SESSION['loggedin'])) {
$userid = $_SESSION['loggedin'];

$rollcheck_query = $pdo->prepare('SELECT persoon FROM users WHERE userid = :id');
$rollcheck_query->bindParam('id', $userid);
$rollcheck_query->execute();
$rollcheck_result = $rollcheck_query->fetch();
    
    if ($rollcheck_result['persoon'] != 'werkgever') {
        ?>
        <H1>U heeft geen toegang tot deze pagina!</H1>
        <?php
        ?>
        <a href="home.php">terug naar startpagina</a> 
        <?php
        die();
        }
} else {
    header('location: login.php');
    die();
}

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
    $location_delete = $pdo->prepare('DELETE FROM `locations` where location_id = :id');
    $location_delete->bindParam('id', $_POST['location_id']);
    $location_delete->execute();
    header("location: admin_overview_page.php");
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
            </tr>
        <?php } ?>
    </table>
    </div>
    <div class="column">
    <table>
        <h1>locaties</h1>
        <tr>
            <th>locatie id</th>
            <th>locatie naam</th>
            <th>veiligheids instructie</th>
            <th>acties</th>
        </tr>
            <?php
                foreach ($locations as $a) {?>
                    <tr>
                        <td><?= $a['location_id'] ?></td>
                        <td><?= $a['location'] ?> </td>
                        <td><?= $a['safety_instructions']?></td>
                        <td>
                        <form method="post">
                        <input type="hidden" name="location_id" value="<?= $a['location_id'] ?>">
                        <input type="submit" name="aanpassen" value="aanpassen">
                        <input type = submit name="delete" value="delete"></td>
                        
                        </form>
            <?php } ?>
    </table>
    <button onclick="window.location.href='location_add.php'"> locatie toevoegen</button>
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
</body>
</html>