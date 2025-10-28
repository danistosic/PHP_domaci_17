<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "web_shop";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Greška u konekciji: " . $conn->connect_error);
}
?>

