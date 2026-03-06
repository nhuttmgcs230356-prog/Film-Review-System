<?php
try {
    // Đã đổi dbname thành film_review_db
    $pdo = new PDO('mysql:host=localhost;dbname=film_review_db;charset=utf8', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Unable to connect to the database: " . $e->getMessage());
}