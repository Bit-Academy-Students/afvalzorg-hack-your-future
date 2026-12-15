<?php

session_start();

require_once("../database/db.php");

// Ошибки базы данных должны выбрасывать исключения, а не пропадать молча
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

    <title>Incheck</title>

    <link rel="stylesheet" href="../css_code/style.css">

</head>

<body>

    <form method="POST" class="check-form">

        <button type="submit" class="incheck-button" name="incheck">
            Inchecken
        </button>

        <button type="submit" class="outcheck-button" name="outcheck">
            Uitchecken
        </button>

    </form>

    <h2><?php echo htmlspecialchars($melding); ?></h2>

    <img
        class="logo-image"
        src="../images/afvalzorg_logo.png"
        alt="Logo"
    >

</body>
</html>