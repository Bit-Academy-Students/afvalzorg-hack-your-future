<?php
// Dit bestand vraagt bevestiging voordat een gebruikersaccount wordt verwijderd.

session_start();
require_once("../database/db.php");

// check dat er wel een user id is meegegeven
if (!isset($_SESSION['user_id'])) {
    ?>
    <a href="admin_overview_page.php">geen account opgegeven</a>
    <?php
    exit();
}

// haalt de nodige informatie op uit de database
$user_id = $_SESSION['user_id'];
    
$user_info = $pdo->prepare('SELECT * FROM users WHERE user_id = :user_id');
$user_info->bindParam('user_id', $user_id);
$user_info->execute();
$user_info = $user_info->fetch();

if (!$user_info) {
    die("account niet gevonden!");
}

// als de ingelogde gebruiker geen werkgever is dan stopt de website en krijg je een link om terug naar de home pagina te gaan
if (!isset($_SESSION['loggedInWerkgever'])) {
    ?>
    <H1>U heeft geen toegang tot deze pagina!</H1>
    <a href="home.php">terug naar startpagina</a> 
    <?php
    die();
    }
    
    // als de gebruiker op ja drukt word de gekozen gebruiker account verwijderd en word je teruggestuurt naar de admin overview pagina.
    if (isset($_POST['Ja'])) {
        $user_id = $_POST['user_id'];
        $delete_user = $pdo->prepare("DELETE FROM users WHERE user_id = :id");
        $delete_user->bindParam('id', $user_id);
        $delete_user->execute();
        header("location: admin_overview_page.php");
        exit();
    }
    // gebruiker word terug gestuurd naar de admin
    if (isset($_POST['Nee'])) {
        header("location: admin_overview_page.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="EN">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>editing Product</title>
        <script src="../js_code/script.js" defer></script>
        <link rel="stylesheet" href="../css_code/style.css">
        <link rel="stylesheet" href="../css_code/edit.css">
    </head>
    <body>
        
    <div class="navbar">

    </div>

    <div class="container">
        <form method="POST">
            <h1>Weet u zeker dat u het account van <?= $user_info['voornaam']?> <?= $user_info['achternaam'] ?> met de Email: <?= $user_info['E_MAIL'] ?> will verwijderen?</h1>
            <input type="hidden" name="user_id" value="<?= $user_info['user_id'] ?>">
            <input type="submit" id="Ja" name="Ja" value="Ja">
            <input type="submit" id="Nee" name="Nee" value="Nee">
            </form>
    </div>
        <img class="logo-image" src="../images/afvalzorg_logo.png" alt="Logo">
    </body>
    </html>