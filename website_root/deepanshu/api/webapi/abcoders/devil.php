<?php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'Your_database');
define('DB_PASSWORD', 'Your_database');
define('DB_NAME', 'Your_database');

function getDBConnection() {
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}
?>
