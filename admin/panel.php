<?php
include "../backend/conexion.php";

$sql = "SELECT * FROM reservas ORDER BY fecha DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel de Reservas - Jerik Tours</title>
<style>
table { width: 100%; border-collapse: collapse; }
th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
th { background-color: #0077b6; color: white; }
</style>
</head>
<body>

<h1>Panel de Reservas</h1>

<table>
  <thead>
    <tr>
      <th>ID</th><th>Nombre</th><th>Email</th><th>Destino</th><th>Fecha</th><th>Personas</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['nombre']) ?></td>
      <td><?= htmlspecialchars($row['email']) ?></td>
      <td><?= htmlspecialchars($row['destino']) ?></td>
      <td><?= $row['fecha'] ?></td>
      <td><?= $row['personas'] ?></td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

</body>
</html>