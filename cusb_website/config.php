<?php
// config.php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "cusb_datab";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>


