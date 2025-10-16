<?php
$host = "localhost";
$user = "root"; // Change if using a different user
$pass = "root"; // Change if you have set a password
$dbname = "medplus"; // Change to your actual database name

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
