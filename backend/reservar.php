<?php
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $destino = $_POST['destino'];
    $fecha = $_POST['fecha'];
    $personas = $_POST['personas'];
    
    $stmt = $conn->prepare("INSERT INTO reservas (nombre,email,destino,fecha,personas) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $nombre, $email, $destino, $fecha, $personas);
    
    if ($stmt->execute()) {
        echo "<script>alert('Reserva realizada correctamente'); window.location.href='../index.php';</script>";
    } else {
        echo "<script>alert('Error al realizar la reserva'); window.location.href='../index.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>