<?php
// Dit bestand controleert de logingegevens en stuurt gebruikers naar hun juiste pagina.

session_start();

require_once("../database/db.php");

$emailError = "";
$passwordError = "";
$loginError = "";
$registerError = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (empty($_POST['email'])) {
        $emailError = "email kan niet leeg zijn!";
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $emailError = "Ongeldig emailadres!";
    } else {
        $email = $_POST['email'];
    }

    if (empty($_POST['password'])) {
        $passwordError = "Wachtwoord kan niet leeg zijn!";
    } else {
        $password = $_POST['password'];
    }

    if (
        empty($emailError) &&
        empty($passwordError) &&
        empty($loginError) &&
        empty($registerError) 
    ) {
        $statement = $pdo->prepare("SELECT * FROM users WHERE E_MAIL = :email");
        $statement->execute([':email' => $email]);
        $user = $statement->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['persoon'] == "werknemer") {
                $_SESSION['loggedInWerknemer'] = $user['user_id'];
                header("Location: instructie.php");
                exit();
            } elseif ($user['persoon'] == "chauffeur") {
                $_SESSION['loggedInChauffeur'] = $user['user_id'];
                header("Location: instructie.php");
                exit();
            } elseif ($user['persoon'] == "leverancier") {
                $_SESSION['loggedInLeverancier'] = $user['user_id'];
                header("Location: instructie.php");
                exit();
            } elseif ($user['persoon'] == "werkgever") {
                $_SESSION['loggedInWerkgever'] = $user['user_id'];
                header("Location: instructie.php");
                exit();            
            } else {
                $registerError = "registreer in de registratie-pagina!";
            }
        } else {
            $loginError = "Onjuiste email of wachtwoord!";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="../js_code/script.js" defer></script>
    <link rel="stylesheet" href="../css_code/login.css">
</head>

<body>

    <div class="navbar">

    </div>
    <div class="container">
        <h1>Login</h1>
        <div>
            <form method="POST">
                email <input type="email" id="email" name="email">
                <span class="error"><?php echo $emailError; ?></span><br><br>
                password <input type="password" id="password" name="password" maxlength="50" minlength="8">
                <span class="error"><?php echo $passwordError;?></span><br><br>
                <span class="error"><?php echo $loginError; ?></span><br><br>
                <input type="submit" value="inloggen">
                <span class="error"><a href="register.php"> <?php echo $registerError; ?></a></span><br><br>
            </form>
        </div>
        <button onclick="window.location.href='register.php'">Registreren</button>
    </div>
    <img class="logo-image" src="../images/afvalzorg_logo.png" alt="Logo">
</body>

</html>