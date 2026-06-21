<?php
$servername = "localhost";
$username = "root";
$password = "";  // or your password
$dbname = "awash";
$port = 3307;    // <-- IMPORTANT

$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>
