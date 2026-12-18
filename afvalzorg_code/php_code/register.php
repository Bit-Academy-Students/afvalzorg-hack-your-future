<?php
// Dit bestand registreert een nieuw gebruikersaccount.

require_once("../database/db.php");

$nameError = "";
$lastnameError = "";
$emailError = "";
$phoneError = "";
$persoonError = "";
$wachtwoordError = "";
$bevestigWachtwoordError = "";
$onjuisteWachtwoordError = "";
$formValues = [
    'voornaam' => '',
    'achternaam' => '',
    'email' => '',
    'telefoonnummer' => '',
    'persoon' => '',
];

if (isset($_POST['register'])) {
    foreach ($formValues as $field => $value) {
        $formValues[$field] = trim($_POST[$field] ?? '');
    }

    if ($formValues['voornaam'] === '') {
        $nameError = "Naam kan niet leeg zijn!";
    } elseif (!preg_match("/^[\p{L} '-]+$/u", $formValues['voornaam'])) {
        $nameError = "Alleen letters, spaties, apostrof en koppelteken toegestaan!";
    }

    if ($formValues['achternaam'] === '') {
        $lastnameError = "Achternaam kan niet leeg zijn!";
    } elseif (!preg_match("/^[\p{L} '-]+$/u", $formValues['achternaam'])) {
        $lastnameError = "Alleen letters, spaties, apostrof en koppelteken toegestaan!";
    }

    if ($formValues['email'] === '') {
        $emailError = "Email kan niet leeg zijn!";
    } elseif (!filter_var($formValues['email'], FILTER_VALIDATE_EMAIL)) {
        $emailError = "Ongeldig emailadres!";
    }

    if ($formValues['telefoonnummer'] === '') {
        $phoneError = "Telefoonnummer kan niet leeg zijn!";
    } elseif (!preg_match('/^\+[1-9][0-9]{3,14}$/', $formValues['telefoonnummer'])) {
        $phoneError = "Gebruik een internationaal nummer, bijvoorbeeld +31612345678.";
    }

    if ($formValues['persoon'] === '') {
        $persoonError = "Kies een rol.";
    } elseif (!in_array($formValues['persoon'], ['werknemer', 'leverancier', 'chauffeur'], true)) {
        $persoonError = "Ongeldige rol.";
    }

    $wachtwoord = $_POST['password'] ?? '';
    $bevestigwachtwoord = $_POST['passwordconfirm'] ?? '';

    if ($wachtwoord === '') {
        $wachtwoordError = "Wachtwoord kan niet leeg zijn!";
    } elseif (strlen($wachtwoord) < 8) {
        $wachtwoordError = "Het wachtwoord moet minimaal 8 tekens bevatten.";
    }

    if ($bevestigwachtwoord === '') {
        $bevestigWachtwoordError = "Wachtwoord kan niet leeg zijn!";
    } elseif ($wachtwoord !== $bevestigwachtwoord) {
        $onjuisteWachtwoordError = "Wachtwoorden zijn niet hetzelfde!";
    }

    if ($emailError === '') {
        $emailCheck = $pdo->prepare('SELECT 1 FROM users WHERE E_MAIL = :email LIMIT 1');
        $emailCheck->execute([':email' => $formValues['email']]);

        if ($emailCheck->fetchColumn()) {
            $emailError = "Dit emailadres is al geregistreerd.";
        }
    }

    if (
        empty($nameError) &&
        empty($lastnameError) &&
        empty($emailError) &&
        empty($phoneError) &&
        empty($persoonError) &&
        empty($wachtwoordError) &&
        empty($bevestigWachtwoordError) &&
        empty($onjuisteWachtwoordError)
    ) {
        $hashed_password = password_hash($wachtwoord, PASSWORD_DEFAULT);

        try {
            $statement = $pdo->prepare(
                "INSERT INTO users (voornaam, achternaam, E_MAIL, telefoonnummer, persoon, password)
                 VALUES (:voornaam, :achternaam, :email, :telefoonnummer, :persoon, :password)"
            );
            $statement->execute([
                ':voornaam' => $formValues['voornaam'],
                ':achternaam' => $formValues['achternaam'],
                ':email' => $formValues['email'],
                ':telefoonnummer' => $formValues['telefoonnummer'],
                ':persoon' => $formValues['persoon'],
                ':password' => $hashed_password,
            ]);
        } catch (PDOException $error) {
            if ((int) $error->getCode() === 23000) {
                $emailError = "Dit emailadres is al geregistreerd.";
            } else {
                error_log('Registratie fout: ' . $error->getMessage());
                $emailError = "Registratie is tijdelijk niet mogelijk. Probeer het later opnieuw.";
            }
        }

        if ($emailError === '') {
            header("Location: login.php");
            exit();
        }
    }
}

if (isset($_POST['return'])) {
    header('location: login.php');
    exit();
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="../js_code/script.js" defer></script>
    <link rel="stylesheet" href="../css_code/login.css">
</head>

<body>

    <div class="navbar">

    </div>
    <div class="container">

        <h1>Registreren</h1>
        <form method="POST" novalidate>
            Voornaam <input type="text" name="voornaam" id="voornaam" value="<?= htmlspecialchars($formValues['voornaam']) ?>" required>
            <span class="error">* <?php echo $nameError; ?></span><br><br>

            Achternaam <input type="text" name="achternaam" id="achternaam" value="<?= htmlspecialchars($formValues['achternaam']) ?>" required>
            <span class="error">* <?php echo $lastnameError; ?></span><br><br>

            e-mail <input type="email" name="email" id="email" value="<?= htmlspecialchars($formValues['email']) ?>" required placeholder="example@gmail.com">
            <span class="error">* <?php echo $emailError; ?></span><br><br>

            telefoonnummer <input type="text" name="telefoonnummer" id="telefoonnummer" maxlength="16" value="<?= htmlspecialchars($formValues['telefoonnummer']) ?>" required placeholder="+310612345678">
            <span class="error">* <?php echo $phoneError; ?></span><br><br>

            Wie bent u? <br><br>
            Werknemer <input type="radio" id="werknemer" name="persoon" value="werknemer" <?= $formValues['persoon'] === 'werknemer' ? 'checked' : '' ?>><br>
            Leverancier <input type="radio" id="leverancier" name="persoon" value="leverancier" <?= $formValues['persoon'] === 'leverancier' ? 'checked' : '' ?>><br>
            Chauffeur <input type="radio" id="chauffeur" name="persoon" value="chauffeur" <?= $formValues['persoon'] === 'chauffeur' ? 'checked' : '' ?>><br>
            <span class="error">* <?php echo $persoonError; ?></span><br><br>

            Wachtwoord <input type="password" id="password" name="password" maxlength="50" minlength="8" required placeholder="Min: 8 tekens">
            <span class="error">* <?php echo $wachtwoordError; ?></span><br><br>

            Wachtwoord bevestigen <input type="password" id="passwordconfirm" name="passwordconfirm" maxlength="50" minlength="8" required placeholder="Min:8 tekens">
            <span class="error">* <?php echo $bevestigWachtwoordError; ?></span><br><br>
            <span class="error">* <?php echo $onjuisteWachtwoordError; ?></span><br><br>

            <input type="submit" name="register" value="Registreren">
            <input type="submit" name="return" value="return">
        </form>
    </div>
    <img class="logo-image" src="../images/afvalzorg_logo.png" alt="Logo">
</body>

</html>