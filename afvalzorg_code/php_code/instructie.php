
<?php

session_start();

require_once("../database/db.php");

if (!isset($_SESSION['loggedInWerknemer']) && !isset($_SESSION['loggedInLeverancier']) && !isset($_SESSION['loggedInChauffeur']) && !isset($_SESSION['loggedInWerkgever'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['loggedInWerknemer'] ?? $_SESSION['loggedInLeverancier'] ?? $_SESSION['loggedInChauffeur'] ?? $_SESSION['loggedInWerkgever'];

$getlocation = $pdo->prepare("SELECT location FROM users WHERE user_id = :user_id");
$getlocation->bindParam(':user_id', $user_id);
$getlocation->execute();
$location = $getlocation->fetchColumn();

$statement = $pdo->prepare("SELECT * FROM users");
$statement->execute();
$user = $statement->fetch();

$locationinstruction = $pdo->prepare("SELECT * FROM locations WHERE location = :location");
$locationinstruction->bindParam(':location', $location);
$locationinstruction->execute();
$instructions = $locationinstruction->fetch();

$melding = "";

if (isset($_POST['ondertekenen']) && $instructions) {

    $instruction_id = $instructions['locationid'];

    $checkSignature = $pdo->prepare("
        SELECT id
        FROM user_instruction_signatures
        WHERE user_id = :user_id
        AND instruction_id = :instruction_id
        AND signed_at >= CURDATE()
        AND signed_at < CURDATE() + INTERVAL 1 DAY
        LIMIT 1
    ");

    $checkSignature->execute([
        ':user_id' => $user_id,
        ':instruction_id' => $instruction_id
    ]);

    $signature = $checkSignature->fetch();

    if ($signature) {

        $melding = "Je hebt deze veiligheidsinstructie vandaag al ondertekend.";

    } elseif (isset($_POST['accepted'])) {

        $insertSignature = $pdo->prepare("
            INSERT INTO user_instruction_signatures
            (user_id, instruction_id, accepted)
            VALUES (:user_id, :instruction_id, 1)
        ");

        $insertSignature->execute([
            ':user_id' => $user_id,
            ':instruction_id' => $instruction_id
        ]);

        $melding = "Je hebt de veiligheidsinstructie succesvol ondertekend!";
        $_SESSION['half_verified'] = $user['user_id'];
        header("Location: incheck.php");
        exit();

    } else {

        $melding = "Je moet eerst akkoord gaan met de veiligheidsverklaring.";

    }
}

?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veiligheidsinstructie</title>
    <script src="../js_code/instructie.js" defer></script>
    <link rel="stylesheet" href="../css_code/instructie.css">
</head>

<body id="body">
    <div class="navbar">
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

    <div class="instructie-container">
        <h1>Veiligheidsinstructie</h1>
        <p>Druk op de locatie waar u bent en bekijk de veiligheidsinstructies.</p>
    </div>

    <div class="locatie-buttons">
        <button id="locatieButton1">Wieringermeer</button>
        <button id="locatieButton2">Nauerna</button>
        <button id="locatieButton3">Het Groene Schip</button>
        <button id="locatieButton4">De Liede</button>
        <button id="locatieButton5">Zeeasterweg</button>
        <button id="locatieButton6">Geldermalsen</button>
        <button id="locatieButton7">Neer</button>
        <button id="locatieButton8">Brunssum</button>
        <button id="locatieButton9">Belvédère Maastricht</button>
    </div>


        <img src='../images/afvalzorg_logo.png' alt='Afval' class='logo-image'>
    <div id="instructiepopup" class="popup-instructie">
        <div class="popup-box">

            <h2>Veiligheidsinstructie</h2>

            <p>
                <?php echo htmlspecialchars(
                    $instructions['safety_instructions'] ?? 'Geen instructies gevonden voor deze locatie.'
                ); ?>
            </p>

            <h2>Veiligheidsfilmpje</h2>

            <video id="safetyVideo" width="400" controls>
                <source src="mov_bbb.mp4" type="video/mp4">
                Je browser ondersteunt deze video niet.
            </video>

            <form method="POST">

                <h2>Digitale ondertekening</h2>

                <p>
                    Ik verklaar dat ik de veiligheidsinstructie heb gelezen,
                    het veiligheidsfilmpje heb bekeken en de veiligheidsregels begrijp.
                </p>

                <label for="akkoord"> Ik ga akkoord met de veiligheidsverklaring.</label><br>
                <input id="akkoord" type="checkbox" name="accepted" value="1" required>

                <br><br>
                <button onclick="window.location.href='../php_code/home.php'" class="ondertekenen" type="submit" name="ondertekenen">
                    Ondertekenen
                </button>
                <button class="sluiten" type="button" id="sluitPopup">
                    Sluiten
                </button>
            </form>

            <p>
                <?php echo htmlspecialchars($melding); ?>
            </p>

        </div>
    </div>

</body>

</html>
