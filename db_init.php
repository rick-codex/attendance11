<?php
// db_init.php — MySQL connection for phpMyAdmin

function getDB() {
    $host     = 'localhost';
    $dbname   = 'login_system';
    $username = 'root';       // default phpMyAdmin username
    $password = '';           // default phpMyAdmin password (empty on XAMPP/WAMP)

    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    return $db;
}
?>