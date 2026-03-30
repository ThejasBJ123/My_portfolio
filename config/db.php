<?php
// config/db.php

if (!isset($_SERVER['HTTP_HOST']) || $_SERVER['HTTP_HOST'] == 'localhost' || $_SERVER['HTTP_HOST'] == '127.0.0.1') {
    // Localhost settings (XAMPP) or CLI
    $host = 'localhost';
    $dbname = 'portfolio_db';
    $username = 'root';
    $password = '';
} else {
    // Hostinger settings (thejasbj.com)
    // Update these when you are ready to host!
    $host = 'localhost'; 
    $dbname = 'u123456789_portfolio'; 
    $username = 'u123456789_thejas'; 
    $password = 'your_hostinger_db_password'; 
}


try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>