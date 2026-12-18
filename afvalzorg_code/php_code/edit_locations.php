<?php
// Dit bestand laat een beheerder een bestaande locatie aanpassen.

session_start();
require_once("../database/db.php");
require_once("location_image_helper.php");
if (!isset($_SESSION['location_id'])) {
    ?>
    <a href="admin_overview_page.php">geen locatie opgegeven</a>
    <?php
    exit();
}
$lo_id = $_SESSION['location_id'];

// haalt de nodige informatie uit de database
$location_info = $pdo->prepare('SELECT * FROM locations WHERE locationid = :lo_id');
$location_info->bindParam('lo_id', $lo_id);
$location_info->execute();
$location_info = $location_info->fetch();

if (!$location_info) {
    die("Locatie niet gevonden!");
}

// checkt de rol van de gebruiker
if (!isset($_SESSION['loggedInWerkgever'])) {
    ?>
    <H1>U heeft geen toegang tot deze pagina!</H1>
    <a href="home.php">terug naar startpagina</a> 
    <?php
    die();
    }
    
    if (isset($_POST['opslaan'])) {
        if (!empty($_POST['location_name']) || !empty($_POST['safety'])) {
            // haalt de informatie uit de form en zet het om in een normale variabele
            $name = trim($_POST['location_name'] ?? '');
            $safety_instructions = trim($_POST['safety'] ?? '');
            $image_url = trim($_POST['image_url'] ?? '');
            $image_scheme = parse_url($image_url, PHP_URL_SCHEME);
            $new_image_path = null;
            $remove_image = isset($_POST['remove_image']);

            // checkt of de afbeelding link geldig is
            if (
                $image_url !== '' && (!filter_var($image_url, FILTER_VALIDATE_URL) || !in_array($image_scheme, ['http', 'https'], true))
            ) {
                die('De afbeelding-URL is ongeldig.');
            }

            try {
                $new_image_path = saveLocationImage($_FILES['location_image'] ?? []);
                $stored_image = $new_image_path
                    ?? ($remove_image ? '' : ($image_url !== '' ? $image_url : $location_info['image_url']));
                // de update query
                $update_locations = $pdo->prepare(
                    "UPDATE locations
                     SET location = :location,
                         safety_instructions = :safety_instruction,
                         image_url = :image_url
                     WHERE locationid = :lo_id"
                );
                // verbind de variabelen met de parameters
                $update_locations->bindParam('location', $name);
                $update_locations->bindParam('safety_instruction', $safety_instructions);
                $update_locations->bindParam('image_url', $stored_image);
                $update_locations->bindParam('lo_id', $lo_id);
                $update_locations->execute();

                if ($location_info['image_url'] !== $stored_image) {
                    deleteLocationImage($location_info['image_url']);
                }
                // stuurt de gebruiker terug naar de admin pagina nadat de locatie is veranderd
                header("location: admin_overview_page.php");
                exit();
            } catch (RuntimeException $error) {
                if ($new_image_path) {
                    deleteLocationImage($new_image_path);
                }
                die($error->getMessage());
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="EN">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>editing Product</title>
        <script src="../js_code/script.js" defer></script>
        <link rel="stylesheet" href="../css_code/style.css">
        <link rel="stylesheet" href="../css_code/edit.css">
    </head>
    <body>
        
    <div class="navbar">

    </div>
    <!-- het formulier zelf -->
    <div class="container">
        <form method="POST" enctype="multipart/form-data">
            <h1>locatie informatie aanpassen</h1>
            
            <label for="location_name">locatie naam     :</label><br>
            <input type="text" name="location_name" id="location_name" value="<?= $location_info['location'] ?>" required><br>
            
            <label for="safety">veiligheids instructie      :</label><br>
            <textarea name="safety" id="safety"><?= $location_info['safety_instructions'] ?></textarea><br>
            <label for="image_url">Directe URL van de ingangsfoto (optioneel):</label><br>
            <?php
                $external_image_url = filter_var($location_info['image_url'] ?? '', FILTER_VALIDATE_URL)
                    ? $location_info['image_url']
                    : '';
            ?>
            <input type="url" name="image_url" id="image_url" value="<?= htmlspecialchars($external_image_url) ?>"><br>
            <?php if (!empty($location_info['image_url'])) { ?>
                <img class="current-location-image" src="<?= htmlspecialchars($location_info['image_url']) ?>" alt="Huidige ingangsfoto">
            <?php } ?>
            <label for="location_image">Nieuwe ingangsfoto uploaden:</label><br>
            <input type="file" name="location_image" id="location_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"><br>
            <p class="form-help">JPG, PNG of WebP, maximaal 5 MB. Een upload heeft voorrang op de URL.</p>
            <label class="remove-image-label">
                <input type="checkbox" name="remove_image" value="1">
                Huidige foto verwijderen
            </label><br>
            <input type="submit" id = "opslaan" name="opslaan" value="opslaan">
            <button type="button" onclick="window.location.href='admin_overview_page.php'">terug</button>
        </form>
    </div>
        <img class="logo-image" src="../images/afvalzorg_logo.png" alt="Logo">
    </body>
    </html>