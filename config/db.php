<?php
// LOCALHOST CONFIG )
// $servername = "localhost";
// $username   = "root";
// $password   = "";
// $dbname     = "fitness_club";

// STUDENT SERVER CONFIG (Production)
$servername = "localhost";
$username   = "np02cs4a240054";
$password   = "AAXmJr2Pgs";
$dbname     = "np02cs4a240054";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");
?>
