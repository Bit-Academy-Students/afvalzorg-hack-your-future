<?php
// Dit bestand toont locaties, veiligheidsinstructies en verwerkt de digitale ondertekening.

session_start();

require_once("../database/db.php");

// checkt dat de gebruiker ingelogd is, als dat niet zo is worden ze teruggestuurd naar login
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
    // haalt de locatie data van de database
    $checkLocation = $pdo->prepare("
        SELECT *
        FROM locations
        WHERE location = :location
    ");

    $checkLocation->execute([
        ':location' => $selectedLocation
    ]);

    $location = $checkLocation->fetch();

    if ($location) {

        $_SESSION['selected_location'] = $selectedLocation;

        header("Location: instructie.php?location=" . rawurlencode($selectedLocation));
        exit;

    } else {
        $melding = "Deze locatie bestaat niet.";
    }
}

$selectedLocation = $_GET['location'] ?? null;

if (!$selectedLocation) {
    unset($_SESSION['selected_location'], $_SESSION['half_verified']);
}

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

    if (!$instructions) {
        unset($_SESSION['selected_location']);
        $selectedLocation = null;
    }
}

$locations = $pdo->query("
    SELECT locationid, location, image_url
    FROM locations
    ORDER BY location
");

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

    <script src="../js_code/script.js" defer></script>
    <script src="../js_code/instructie.js" defer></script>
    <link rel="stylesheet" href="../css_code/instructie.css">
</head>

<body id="body">
    <div class="navbar">
        <nav class="page-nav">
            <a href="home.php">Home</a>
        <?php if (isset($_SESSION['loggedInWerkgever'])) {?>
            <a href="admin_overview_page.php">Admin pagina</a>
        <?php } ?>
        </nav>
        <div id="languageSwitcher" class="dropdown language-switcher">

            <button class="dropbtn">taal v</button>

            <div class="dropdown-content">
                <button id="btnNl">nederlands</button>
                <button id="btnDe">deutsch</button>
                <button id="btnEn">english</button>
            </div>

        </div>

    </div>

    <main class="page-shell">
        <section class="hero">
            <span class="eyebrow">Veilig werken begint hier</span>
            <h1>Kies jouw locatie</h1>
            <p>Bekijk de ingang, lees de veiligheidsinstructie en ga daarna akkoord.</p>
        </section>

        <form method="POST" class="location-grid">
            <?php foreach ($locations as $location) { ?>
                <button type="submit" name="select_location" value="<?= htmlspecialchars($location['location']) ?>" class="location-card">
                    <span class="location-card-image">
                        <?php if (!empty($location['image_url'])) { ?>
                            <img src="<?= htmlspecialchars($location['image_url']) ?>" alt="Ingang van <?= htmlspecialchars($location['location']) ?>">
                        <?php } else { ?>
                            <span class="image-placeholder">Foto volgt</span>
                        <?php } ?>
                    </span>
                    <span class="location-card-content">
                        <span class="location-name"><?= htmlspecialchars($location['location']) ?></span>
                        <span class="location-action">Bekijk instructie <span aria-hidden="true">→</span></span>
                    </span>
                </button>
            <?php } ?>
        </form>
    </main>

    <img src="../images/afvalzorg_logo.png" alt="Afval" class="logo-image">

    <div
        id="instructiepopup"
        class="popup-instructie"
        style="<?php echo ($selectedLocation && $instructions) ? 'display: flex;' : 'display: none;'; ?>"
    >

        <section class="popup-box">
            <button class="popup-close" type="button" id="sluitPopup" aria-label="Sluiten">×</button>

            <div class="popup-heading">
                <span class="eyebrow">Jouw locatie</span>
                <h2><?= htmlspecialchars($instructions['location']) ?></h2>
            </div>

            <?php if (!empty($instructions['image_url'])) { ?>
                <img
                    class="location-image"
                    src="<?= htmlspecialchars($instructions['image_url']) ?>"
                    alt="Ingang van <?= htmlspecialchars($instructions['location']) ?>"
                >
            <?php } else { ?>
                <div class="location-image-placeholder">
                    <span>Geen ingangsfoto toegevoegd</span>
                </div>
            <?php } ?>

            <div class="instruction-content">
                <section>
                    <span class="section-label">Veiligheidsinstructie</span>
                    <p>
                        <?php echo htmlspecialchars(
                            $instructions['safety_instructions'] ?? 'Geen instructies gevonden voor deze locatie.'
                        ); ?>
                    </p>
                </section>

                <section>
                    <span class="section-label">Veiligheidsfilmpje</span>
                    <video id="safetyVideo" controls>
                        <source src="mov_bbb.mp4" type="video/mp4">
                        Je browser ondersteunt deze video niet.
                    </video>
                </section>

                <form method="POST" class="signature-form">
                    <span class="section-label">Digitale ondertekening</span>
                    <p>Ik verklaar dat ik de veiligheidsinstructie heb gelezen, het veiligheidsfilmpje heb bekeken en de regels begrijp.</p>
                    <label class="checkbox-label" for="akkoord">
                        <input id="akkoord" type="checkbox" name="accepted" value="1" required>
                        <span>Ik ga akkoord met de veiligheidsverklaring.</span>
                    </label>
                    <div class="popup-actions">
                        <button class="ondertekenen" type="submit" name="ondertekenen">Ondertekenen</button>
                        <button class="sluiten" type="button" id="sluitPopupSecondary">Sluiten</button>
                    </div>
                </form>

                <?php if ($melding !== '') { ?>
                    <p class="message"><?= htmlspecialchars($melding) ?></p>
                <?php } ?>
            </div>
        </section>

    </div>

</body>
</html>