<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "newsroom";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8");

?>