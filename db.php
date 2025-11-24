<?php
// db.php - returns a PDO connection to the local SQLite DB.
// This centralizes the DB logic for all pages.

function getDB(){
    $dbFile = __DIR__ . '/data/app.db';
    if (!file_exists($dbFile)) {
        die('Database not found. Run init_db.php first.');
    }
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
}
?>