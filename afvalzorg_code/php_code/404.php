<?php
// Dit bestand toont een vriendelijke foutpagina wanneer een pagina niet bestaat.
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Pagina niet gevonden</title>
    <script src="../js_code/script.js" defer></script>
    <link rel="stylesheet" href="../css_code/error.css">
</head>
<body>
    <main class="error-card">
        <span class="error-code">404</span>
        <h1>Pagina niet gevonden</h1>
        <p>De pagina die je zoekt bestaat niet of is verplaatst.</p>
        <a href="../php_code/login.php">Terug naar de loginpagina</a>
    </main>
</body>
</html>
