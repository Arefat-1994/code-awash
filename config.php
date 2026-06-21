<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "awash";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
// Uncomment this line for debug
// echo "✅ Connected successfully";
?>
