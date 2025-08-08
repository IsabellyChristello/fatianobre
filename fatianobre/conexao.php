<?php
$servername = "localhost";
$username = "root";
$password = ""; // XAMPP default has no password for root
$dbname = "fatianobre";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>


