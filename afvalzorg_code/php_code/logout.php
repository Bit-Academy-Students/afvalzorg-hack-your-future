<?php
// Dit bestand maakt de sessie leeg en stuurt de gebruiker terug naar de loginpagina.

session_start();
unset($_SESSION['loggedInWerknemer']);
unset($_SESSION['loggedInChauffeur']);
unset($_SESSION['loggedInLeverancier']);
unset($_SESSION['loggedInWerkgever']);
header("Location: login.php");

?>