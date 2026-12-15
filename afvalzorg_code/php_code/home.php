<?php

session_start();
require_once('../database/db.php');

if (isset($_SESSION['loggedInWerkgever']) OR isset($_SESSION['loggedInWerknemer']) OR isset($_SESSION['loggedInChauffeur']) OR isset($_SESSION['loggedInleverancier'])) {
    $login_succesful = 'yes';
    } else {
        $login_succesful = 'no';
    }
    
if ($login_succesful == 'no') {
    header("location: login.php");
    die();
}

if (!isset($_SESSION['verified'])){
   header("Location:instructie.php");
    exit;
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
</head>

<body id="body">
    <div class="navbar">
        <a id="navbarbegin">home</a>
        <a href="instructie.php">locatie</a>
        <a href="Logout.php">Uitloggen</a>
        <?php if (isset($_SESSION['loggedInWerkgever'])) {?>
        <a href="admin_overview_page.php">admin pagina</a>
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

    <div id="mijnPopup" class="popup-overlay">
        <div class="popup-box">
            <h2>kiez je taal</h2>
            <h2>Wählen Sie Ihre Sprache</h2>
            <h2>choose your language</h2>
            <button id="popUpNl" onclick="sluitPopup()" >
                <img class="taal-pop-up" src="../images/nederland.png" alt="nederland">
            </button>
            <button id="popUpDe" onclick="sluitPopup()">
                <img class="taal-pop-up" src="../images/duitsland.png" alt="duitsland">
            </button>
            <button id="popUpEn" onclick="sluitPopup()">
                <img class="taal-pop-up" src="../images/engels.png" alt="engels">
            </button>
        </div>
    </div>


    <h1>welkom: name </h1>
    <p>op mijn website kan je de talen aanpassen</p>

    <footer>medemogelijk gemaakt door mijzelf</footer>
    <script src="../js_code/script.js"></script>
</body>

</html>