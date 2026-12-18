<?php
// Dit bestand maakt verbinding met de database en stelt het PDO-object beschikbaar.

$host = '127.0.0.1';
$db = 'st1738846992';
$user = 'st1738846992';
$pass = 'KvIJMoLZc6rR4Ww';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

$pdo = new PDO($dsn, $user, $pass, $options);

