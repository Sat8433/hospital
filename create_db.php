<?php
try {
    $pdo = new PDO("pgsql:host=localhost", "postgres", "123456");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('CREATE DATABASE "hospital-management"');
    echo "Database created successfully\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'already exists') !== false) {
        echo "Database already exists\n";
    } else {
        echo "Connection failed: " . $e->getMessage() . "\n";
    }
}
