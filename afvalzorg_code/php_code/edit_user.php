<?php
// Dit bestand laat een beheerder een bestaande gebruiker aanpassen.

session_start();
require_once("../database/db.php");
if (!isset($_SESSION['user_id'])) {
    ?>
    <a href="admin_overview_page.php">geen account opgegeven</a>
    <?php
    exit();
}
// haalt de benodigde informatie van de database
$user_id = $_SESSION['user_id'];

$user_info = $pdo->prepare('SELECT * FROM users WHERE user_id = :user_id');
$user_info->bindParam('user_id', $user_id);
$user_info->execute();
$user_info = $user_info->fetch();

if (!$user_info) {
    die("account niet gevonden!");
}

if (!isset($_SESSION['loggedInWerkgever'])) {
    ?>
    <H1>U heeft geen toegang tot deze pagina!</H1>
    <a href="home.php">terug naar startpagina</a> 
    <?php
    die();
    }
    
    if (isset($_POST['opslaan'])) {
        // haalt alle informatie uit het formulier en zet het om in normale variabelen voor gemak
            $first_name = $_POST['first_name'];
            $surname = $_POST['surname'];
            $email = $_POST['email'];
            $roll = $_POST['roll'];
            $phone_number = $_POST['phone_number'];
            $update_user = $pdo->prepare("UPDATE users SET voornaam = :Fname, achternaam = :Sname, E_MAIL = :EMAIL, persoon = :roll, telefoonnummer = :phone_number WHERE user_id = :user_id");
            // verbind de variabelen met de parameters
            $update_user->bindParam('Fname', $first_name);
            $update_user->bindParam('Sname', $surname);
            $update_user->bindParam('EMAIL', $email);
            $update_user->bindParam('roll', $roll);
            $update_user->bindParam('phone_number', $phone_number);
            $update_user->bindParam('user_id', $user_id);
            $update_user->execute();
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
            <h1>account informatie aanpassen</h1>

            <label for="first_name">Voornaam</label><br>
            <input type="text" name="first_name" id="first_name" value="<?= $user_info['voornaam'] ?>" required><br>
            
            <label for="surname">Achternaam:</label><br>
            <input type="text" name="surname" id="surname" value="<?= $user_info['achternaam'] ?>" required><br>

            <label for="email">Email:</label><br>
            <input type="text" name="email" id="email" value="<?= $user_info['E_MAIL'] ?>" required><br>

            <label for="roll">Rol:</label><br>
            <select name="roll" id="roll">
                <option value="<?= $user_info['persoon'] ?>">huidig: <?= $user_info['persoon'] ?></option>
                <option value="werknemer">Werknemer</option>
                <option value="leverancier">leverancier</option>
                <option value="chauffeur">chauffeur</option>
                <option value="werkgever">werkgever</option>
            </select><br><br>
            <label for="phone_number">telefoonnummer:</label><br>
            <input type="text" name="phone_number" id="phone_number" value="<?= $user_info['telefoonnummer'] ?>" required><br>
            
            <input type="submit" id = "opslaan" name="opslaan" value="opslaan">
            <button type="button" onclick="window.location.href='admin_overview_page.php'">terug</button>
        </form>
    </div>
        <img class="logo-image" src="../images/afvalzorg_logo.png" alt="Logo">
    </body>
    </html>