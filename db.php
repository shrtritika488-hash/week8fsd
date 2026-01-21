<?php
$host = 'localhost';
$db   = 'employees';
$user = 'root';
$pass = '';

// $host = 'localhost';
// $db   = 'NP03CS4A240035';
// $user = 'NP03CS4A240035';
// $pass = 'P6DvkRL08o';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Database connection failed");
}