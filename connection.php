<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=db_cloud6_223280019;charset=utf8mb4",
    "andri",
    "223280019",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function wajib_login()
{
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}
