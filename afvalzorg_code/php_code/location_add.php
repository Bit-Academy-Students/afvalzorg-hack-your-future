<?php
// Dit bestand maakt een nieuwe locatie aan en kan een ingangsfoto uploaden.

session_start();
require_once("../database/db.php");
require_once("location_image_helper.php");

if (isset($_POST['confirm'])) {
    $safety_instruction = trim($_POST['safety_instructions'] ?? '');
    $name = trim($_POST['location_name'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');
    $image_scheme = parse_url($image_url, PHP_URL_SCHEME);
    $image_path = null;

    if (
        $image_url !== ''
        && (!filter_var($image_url, FILTER_VALIDATE_URL)
            || !in_array($image_scheme, ['http', 'https'], true))
    ) {
        die('De afbeelding-URL is ongeldig.');
    }

    try {
        $image_path = saveLocationImage($_FILES['location_image'] ?? []);
        $stored_image = $image_path ?? $image_url;

        $addition = $pdo->prepare(
            'INSERT INTO locations (location, safety_instructions, image_url)
             VALUES (:name, :safety_instructions, :image_url)'
        );
        $addition->bindParam(':name', $name);
        $addition->bindParam(':safety_instructions', $safety_instruction);
        $addition->bindParam(':image_url', $stored_image);
        $addition->execute();
    } catch (RuntimeException $error) {
        if ($image_path) {
            deleteLocationImage($image_path);
        }
        die($error->getMessage());
    }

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

        <form method="post" enctype="multipart/form-data">
            <label for="location_name">Locatie</label>
            <input type="text" id="location_name" name="location_name" placeholder="Bijv. Zaandam" required>
            <label for="safety_instructions">Veiligheidsinstructie</label>
            <textarea id="safety_instructions" name="safety_instructions" required></textarea>
            <label for="image_url">Directe URL van de ingangsfoto (optioneel)</label>
            <input type="url" id="image_url" name="image_url" placeholder="https://...">
            <label for="location_image">Of upload een ingangsfoto</label>
            <input type="file" id="location_image" name="location_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            <p class="form-help">JPG, PNG of WebP, maximaal 5 MB. Een upload heeft voorrang op de URL.</p>
            <input type="submit" name="confirm" value="toevoegen">
            <button class="terug" type="button" onclick="window.location.href='admin_overview_page.php'">terug</button>
        </form>
    </div>
    <img class="logo-image" src="../images/afvalzorg_logo.png" alt="Logo">
</body>

</html>