<?php
try {
    $pdo = new PDO("pgsql:host=127.0.0.1;port=5432;dbname=laravel_registration", "postgres", 1234);
    echo "Connected to PostgreSQL successfully!";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}