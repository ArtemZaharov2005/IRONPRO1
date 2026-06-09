<?php
$host = 'localhost';
$db   = 'sport_nutrition_db';
$user = 'root';
$pass = 'root'; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Ошибка подключения к БД: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");


session_start();
?>