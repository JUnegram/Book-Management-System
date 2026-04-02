<?php

function get_db() {
    static $pdo;
    if (!$pdo) {
        $dsn = 'mysql:host=localhost;dbname=activity_db;charset=utf8mb4';
        $user = 'root';
        $pass = '';
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        $pdo = new PDO($dsn, $user, $pass, $options);
    }
    return $pdo;
}
