<?php
// db_connect.php
// Returns a $conn mysqli connection for use across the app.
// Edit credentials if your MySQL setup differs.


function db_connect() {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "KidTech";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
?>
