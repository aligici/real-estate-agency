<?php

$host   = 'localhost';
$dbname = 'real-estate-agency';
$user   = 'root';
$pass   = '';

$base_path = rtrim($_SERVER['DOCUMENT_ROOT'], "/");

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: ".$e->getMessage());
}
