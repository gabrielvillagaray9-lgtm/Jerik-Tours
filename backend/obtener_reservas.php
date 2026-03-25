<?php

include "conexion.php";

$sql = "SELECT * FROM reservas";
$resultado = $conn->query($sql);

if ($resultado && $resultado->num_rows > 0) {

    while ($fila = $resultado->fetch_assoc()) {

        echo "Nombre: " . $fila["nombre"] . "<br>";
        echo "Email: " . $fila["email"] . "<br>";
        echo "Teléfono: " . $fila["telefono"] . "<br>";
        echo "Destino: " . $fila["destino"] . "<br>";
        echo "Fecha: " . $fila["fecha"] . "<br>";
        echo "Personas: " . $fila["personas"] . "<br>";
        echo "<hr>";

    }

} else {
    echo "No hay reservas";
}

$conn->close();

?>