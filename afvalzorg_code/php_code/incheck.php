<?php
// Dit bestand verwerkt het in- en uitchecken van een gebruiker op een locatie.

session_start();

require_once("../database/db.php");

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (!isset($_SESSION['half_verified'])) {
    header("Location: home.php");
    exit();
}

$user_id = $_SESSION['loggedInWerknemer']
    ?? $_SESSION['loggedInLeverancier']
    ?? $_SESSION['loggedInChauffeur']
    ?? $_SESSION['loggedInWerkgever']
    ?? null;

if (!$user_id || $_SESSION['half_verified'] != $user_id) {
    header("Location: home.php");
    exit();
}

$location = $_SESSION['selected_location'] ?? null;

if (!$location) {
    header("Location: instructie.php");
    exit();
}

$melding = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['incheck'])) {

        try {

            $pdo->beginTransaction();

            $statement = $pdo->prepare("
                SELECT location
                FROM users
                WHERE user_id = :user_id
                FOR UPDATE
            ");

            $statement->execute([
                ':user_id' => $user_id
            ]);

            $currentLocation = $statement->fetchColumn();

            if ($currentLocation !== 'Niet op locatie') {

                $pdo->rollBack();

                $melding = "Je bent al ingecheckt.";

            } else {

                $updateLocation = $pdo->prepare("
                    UPDATE users
                    SET location = :location
                    WHERE user_id = :user_id
                ");

                $updateLocation->execute([
                    ':location' => $location,
                    ':user_id' => $user_id
                ]);

                $statement = $pdo->prepare("
                    INSERT INTO check_logs (user_id, action, location)
                    VALUES (:user_id, 'checkin', :location)
                ");

                $statement->execute([
                    ':user_id' => $user_id,
                    ':location' => $location
                ]);

                $pdo->commit();

                $_SESSION['verified'] = $user_id;

                header("Location: home.php");
                exit();
            }

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log("Incheck fout: " . $e->getMessage());

            $melding = "Er is iets fout gegaan bij het inchecken.";
        }

    } elseif (isset($_POST['outcheck'])) {

        try {

            $pdo->beginTransaction();

            $statement = $pdo->prepare("
                SELECT location
                FROM users
                WHERE user_id = :user_id
                FOR UPDATE
            ");

            $statement->execute([
                ':user_id' => $user_id
            ]);

            $currentLocation = $statement->fetchColumn();

            // Проверяем только базу данных, а не сессию
            if ($currentLocation === 'Niet op locatie') {

                $pdo->rollBack();

                $melding = "Je bent niet ingecheckt.";

            } else {

                $statement = $pdo->prepare("
                    INSERT INTO check_logs (user_id, action, location)
                    VALUES (:user_id, 'checkout', :location)
                ");

                $statement->execute([
                    ':user_id' => $user_id,
                    ':location' => $currentLocation
                ]);

                $updateLocation = $pdo->prepare("
                    UPDATE users
                    SET location = 'Niet op locatie'
                    WHERE user_id = :user_id
                ");

                $updateLocation->execute([
                    ':user_id' => $user_id
                ]);

                $pdo->commit();

                unset($_SESSION['verified']);
                unset($_SESSION['half_verified']);
                unset($_SESSION['selected_location']);

                header("Location: home.php");
                exit();
            }

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log("Uitcheck fout: " . $e->getMessage());

            $melding = "Er is iets fout gegaan bij het uitchecken.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="nl">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>In- en uitchecken - Afvalzorg</title>

    <script src="../js_code/script.js" defer></script>
    <link rel="stylesheet" href="../css_code/style.css">

</head>

<body>
    <main class="page-shell check-shell">
        <section class="check-header">
            <span class="eyebrow">Locatiebevestiging</span>
            <h1>In- of uitchecken</h1>
            <p>Bevestig je aanwezigheid voor <strong><?= htmlspecialchars($location) ?></strong>.</p>
        </section>

        <section class="check-card">
            <div class="location-summary">
                <span class="card-label">Geselecteerde locatie</span>
                <h2><?= htmlspecialchars($location) ?></h2>
                <p>Controleer de locatie voordat je je aanwezigheid bevestigt.</p>
            </div>

            <form method="POST" class="check-form">
                <button type="submit" class="check-button incheck-button" name="incheck">
                    <span class="button-icon" aria-hidden="true">✓</span>
                    <span><strong>Inchecken</strong><small>Ik ben op deze locatie</small></span>
                </button>

                <button type="submit" class="check-button outcheck-button" name="outcheck">
                    <span class="button-icon" aria-hidden="true">→</span>
                    <span><strong>Uitchecken</strong><small>Ik verlaat deze locatie</small></span>
                </button>
            </form>

            <?php if ($melding !== '') { ?>
                <p class="check-message" role="alert"><?= htmlspecialchars($melding) ?></p>
            <?php } ?>
        </section>
    </main>

    <img
        class="logo-image"
        src="../images/afvalzorg_logo.png"
        alt="Logo"
    >

</body>
</html>