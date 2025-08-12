<?php
define('BASE_URL', 'http://localhost/testrepo/');

// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = 'root';
$db_name = 'plasteel_db';

// PDO connection with error handling
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    // If database doesn't exist, try to create it
    if (strpos($e->getMessage(), "Unknown database") !== false) {
        try {
            $pdo_temp = new PDO("mysql:host=$db_host", $db_user, $db_pass);
            $pdo_temp->exec("CREATE DATABASE IF NOT EXISTS `$db_name`");
            $pdo_temp->exec("USE `$db_name`");
            
            // Now try to connect to the created database
            $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e2) {
            die('Erreur lors de la création de la base de données: ' . $e2->getMessage());
        }
    } else {
        die('Erreur de connexion à la base de données: ' . $e->getMessage());
    }
}

// Helper function for database queries
function db_query($sql, $params = []) {
    global $pdo;
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log('Database error: ' . $e->getMessage());
        return false;
    }
}

// Helper function to fetch single row
function db_fetch_one($sql, $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt ? $stmt->fetch() : false;
}

// Helper function to fetch all rows
function db_fetch_all($sql, $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt ? $stmt->fetchAll() : [];
}

// Helper function to get last insert ID
function db_last_insert_id() {
    global $pdo;
    return $pdo->lastInsertId();
}
?>