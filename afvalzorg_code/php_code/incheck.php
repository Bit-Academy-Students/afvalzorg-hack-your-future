<?php 

session_start();

require_once("db.php");

if (!$_SESSION['Half_verified']) {
    header("Location: home.php");
    exit();
}

$statement = $pdo->prepare("SELECT * FROM users");
$statement->execute();
$user = $statement->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['Verified'] = $user['user_id'];
    header("Location: home.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incheck</title>
</head>
<body>
    <form method="POST">
        <button type="submit" class="incheck-button" value="INCHECK"></button>
    </form>
</body>
</html>