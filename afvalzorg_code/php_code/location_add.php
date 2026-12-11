<?php

session_start();
require_once("../database/db.php");

if (isset($_POST['confirm'])) {
    $safety_instruction = $_POST['safety_instructions'];
    $name = $_POST['location_name'];
    $addition = $pdo->prepare('INSERT INTO locations (location, safety_instructions) VALUES (:name, :safety_instructions)');
    $addition->bindParam(':name', $name);
    $addition->bindParam(':safety_instructions', $safety_instruction);
    $addition->execute();

    header('location: admin_overview_page.php');
    exit();
}

if (isset($_POST['return'])) {
    header('location: admin_overview_page.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="../js_code/script.js" defer></script>
    <link rel="stylesheet" href="../css_code/add.css">
    <link rel="stylesheet" href="../css_code/admin.css">
</head>

<body>

    <div class="navbar">

    </div>

    <div class="container">

        <form method="post">
            <label for="location_name"> locatie</label>
            <input type="text" name="location_name" placeholder="Ex: Zaandam">
            <label for="safety_instructions"> veiligheids instructie</label>
            <input type="text" name="safety_instr">
            <input type="submit" name="confirm" value="toevoegen">
            <input type="submit" name="return" value="return">
        </form>
    </div>
    <img class="logo-image" src="../images/afvalzorg_logo.png" alt="Logo">
</body>

</html>