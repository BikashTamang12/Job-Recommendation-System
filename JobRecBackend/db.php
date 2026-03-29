<?php
$host = "localhost";
$user = "root"; // Change if necessary
$password = "";
$database = "mentis_db";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
