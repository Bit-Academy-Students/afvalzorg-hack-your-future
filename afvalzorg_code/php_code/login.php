<?php

session_start();
require_once("../database/db.php");
var_dump($_POST);

$emailError = "";
$passwordError = "";
$loginError = "";
$registerError = "";
$locationError = "";

$statement = $pdo->prepare("SELECT * FROM locations");
$statement->execute();
$locations = $statement->fetchAll();

if (isset($_POST['login'])) {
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

    $statement = $pdo->prepare("SELECT * FROM users WHERE E_MAIL = :email");
    $statement->bindParam(':email', $email);
    $statement->execute();
    $user = $statement->fetch();

    if (
        empty($emailError) &&
        empty($passwordError) &&
        empty($loginError) &&
        empty($registerError) &&
        empty($locationError)
    ) {
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['loggedin'] = $user['user_id'];
            header("location: instructie.php");
            exit();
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
                <?php if (!empty($emailError)) {?>
                <span class="error">* <?php echo $emailError; ?></span><br><br>
                <?php } ?>
                password <input type="password" id="password" name="password" maxlength="50" minlength="8">
                <?php if (!empty($passwordError)) {?>
                <span class="error"><?= $passwordError;?></span><br><br>
                <?php } ?>

                <?php if (!empty($loginError)) {?>
                <span class="error">* <?= $loginError; ?></span><br><br>
                <?php } ?>
                <input type="submit" name="login" value="inloggen">
                <?php if (!empty($registerError)) {?>
                <span class="error">*<a href="register.php"> <?php echo $registerError; ?></a></span><br><br>
                <?php } ?>
            </form>
        </div>
        <button onclick="window.location.href='register.php'">Registreren</button>
    </div>
</body>
<?php var_dump($_SESSION) ?>
</html>
