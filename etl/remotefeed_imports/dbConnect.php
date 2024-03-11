<?php
$servername = "192.168.0.3";
$username = "pads_popeyeads_web";
$password = "p0p3y3ads";
$dbname = "popeyeads_web_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


?>