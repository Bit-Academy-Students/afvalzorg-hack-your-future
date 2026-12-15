<?php

session_start();

require_once("../database/db.php");

if (
    !isset($_SESSION['loggedInWerknemer']) &&
    !isset($_SESSION['loggedInLeverancier']) &&
    !isset($_SESSION['loggedInChauffeur']) &&
    !isset($_SESSION['loggedInWerkgever'])
) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['loggedInWerknemer']
    ?? $_SESSION['loggedInLeverancier']
    ?? $_SESSION['loggedInChauffeur']
    ?? $_SESSION['loggedInWerkgever'];

$melding = "";

if (isset($_POST['select_location'])) {

    $selectedLocation = $_POST['select_location'];

    $checkLocation = $pdo->prepare("
        SELECT location
        FROM locations
        WHERE location = :location
    ");

    $checkLocation->execute([
        ':location' => $selectedLocation
    ]);

    if ($checkLocation->fetchColumn()) {

        $_SESSION['selected_location'] = $selectedLocation;

        header("Location: instructie.php");
        exit;

    } else {
        $melding = "Deze locatie bestaat niet.";
    }
}

$selectedLocation = $_SESSION['selected_location'] ?? null;

$instructions = false;

if ($selectedLocation) {

    $locationinstruction = $pdo->prepare("
        SELECT *
        FROM locations
        WHERE location = :location
    ");

    $locationinstruction->execute([
        ':location' => $selectedLocation
    ]);

    $instructions = $locationinstruction->fetch();
}

if (isset($_POST['ondertekenen']) && $instructions) {

    if (isset($_POST['accepted'])) {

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

        if (!$signature) {

            $insertSignature = $pdo->prepare("
                INSERT INTO user_instruction_signatures
                (user_id, instruction_id, accepted)
                VALUES (:user_id, :instruction_id, 1)
            ");

            $insertSignature->execute([
                ':user_id' => $user_id,
                ':instruction_id' => $instruction_id
            ]);
        }

        $_SESSION['half_verified'] = $user_id;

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
<<<<<<< HEAD

    <div class="navbar">

=======
    <div class="navbar">
    <?php if (isset($_SESSION['loggedInWerkgever'])) {?>
        <a href="admin_overview_page.php">admin pagina</a>
    <?php } ?>
>>>>>>> 5b550b81a07f43edd46d8bb7881066317e935014
        <div class="dropdown">

            <button class="dropbtn">taal v</button>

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

    <form method="POST" class="locatie-buttons">

        <button type="submit" id="locatieButton1" name="select_location" value="Wieringermeer">Wieringermeer</button>

        <button type="submit" id="locatieButton2" name="select_location" value="Nauerna">Nauerna</button>

        <button type="submit" id="locatieButton3" name="select_location" value="Het Groene Schip">Het Groene Schip</button>

        <button type="submit" id="locatieButton4" name="select_location" value="De Liede">De Liede</button>

        <button type="submit" id="locatieButton5" name="select_location" value="Zeeasterweg">Zeeasterweg</button>

        <button type="submit" id="locatieButton6" name="select_location" value="Geldermalsen">Geldermalsen</button>

        <button type="submit" id="locatieButton7" name="select_location" value="Neer">Neer</button>

        <button type="submit" id="locatieButton8" name="select_location" value="Brunssum">Brunssum</button>

        <button type="submit" id="locatieButton9" name="select_location" value="Belvédère Maastricht">Belvédère Maastricht</button>

    </form>

    <img src="../images/afvalzorg_logo.png" alt="Afval" class="logo-image">

    <div
        id="instructiepopup"
        class="popup-instructie"
        style="<?php echo ($selectedLocation && $instructions) ? 'display: flex;' : 'display: none;'; ?>"
    >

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

<<<<<<< HEAD
                <label>
                    <p>Ik ga akkoord met de veiligheidsverklaring.</p>

                    <input
                        id="akkoord"
                        type="checkbox"
                        name="accepted"
                        value="1"
                        required
                    >
                </label>

                <br><br>

                <button class="ondertekenen" type="submit" name="ondertekenen">
=======
                <label for="akkoord"> Ik ga akkoord met de veiligheidsverklaring.</label><br>
                <input id="akkoord" type="checkbox" name="accepted" value="1" required>

                <br><br>
                <button onclick="window.location.href='../php_code/home.php'" class="ondertekenen" type="submit" name="ondertekenen">
>>>>>>> 5b550b81a07f43edd46d8bb7881066317e935014
                    Ondertekenen
                </button>

                <button class="sluiten" type="button" id="sluitPopup">
                    Sluiten
                </button>

            </form>

            <p><?php echo htmlspecialchars($melding); ?></p>

        </div>

    </div>

</body>
</html>