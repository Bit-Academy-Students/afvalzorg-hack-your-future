<?php 

session_start();

require_once("../database/db.php");

if (!$_SESSION['Half_verified']) {
    header("Location: home.php");
    exit();
}

$statement = $pdo->prepare("SELECT * FROM users");
$statement->execute();
$user = $statement->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['incheck'])) {
        $checkin = $_POST['incheck'];

        $statement = $pdo->prepare("UPDATE check_logs SET action = :checkin WHERE user_id = :user_id");
        $statement->bindParam(":checkin", $checkin);
        $statement->bindParam(":user_id", $user['user_id']);

        $_SESSION['verified'] = $user['user_id'];
        header("Location: home.php"); 
    } elseif (isset($_POST['outcheck'])) {
        $checkout = $_POST['outcheck'];

        $statement = $pdo->prepare("UPDATE check_logs SET action = :checkin WHERE user_id = :user_id");
        $statement->bindParam(":checkout", $checkout);
        $statement->bindParam(":user_id", $user['user_id']); 

        unset($_SESSION['verified']);
        header("Location: home.php");
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incheck</title>
    <link rel="stylesheet" href="../css_code/style.css">
</head>
<body>
    <form method="POST">
        <button type="submit" class="incheck-button" name="incheck" value="INCHECK"></button>
        <button type="submit" class="outcheck-button" name="outcheck" value="CHECK OUT"></button>
    </form>
    <img class="logo-image" src="../images/afvalzorg_logo.png" alt="Logo">
</body>
</html>