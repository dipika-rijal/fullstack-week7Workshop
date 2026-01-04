<?php
$host = "localhost";
$dbname = "NP03CS4A240159";
$user = "NP03CS4A240159";
$pass = "Vzbm3Mm8S4";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("DB Connection failed");
}
