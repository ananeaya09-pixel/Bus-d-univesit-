<?php
// Connexion à MySQL avec PDO (modifier si besoin)
session_start();
$host = 'localhost';
$db   = 'transport_univ';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("Erreur de connexion : importez d'abord database.sql dans phpMyAdmin. (" . $e->getMessage() . ")");
}

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function require_login() {
    if (empty($_SESSION['user'])) { header('Location: login.php'); exit; }
}
