<?php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'tashanw2_Rivestro');
define('DB_PASSWORD', 'tashanw2_Rivestro');
define('DB_NAME', 'tashanw2_Rivestro');

function getDBConnection() {
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}
?>
