<?php
$servername = "localhost";
$username = "nanh05";
$password = "nanh05"; 
$dbname = "hrdtb";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
