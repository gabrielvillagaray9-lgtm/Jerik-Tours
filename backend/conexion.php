<?php
$servername = "localhost";
$username = "root"; // usuario de XAMPP
$password = "";     // contraseña de XAMPP
$dbname = "jerik_tours";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>