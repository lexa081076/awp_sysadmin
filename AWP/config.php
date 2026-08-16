<?php
session_start();

try {
    $pdo = new PDO('mysql:host=localhost;dbname=arm_sysadmin;charset=utf8', 'root', 'root');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}
?>