<?php
// config.php
$DB_HOST='127.0.0.1'; $DB_NAME='laundry'; $DB_USER='root'; $DB_PASS='secret';
$pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
session_start();
