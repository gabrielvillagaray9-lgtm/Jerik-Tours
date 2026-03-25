<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Galería - Jerik Tours</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="estilos.css">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
</head>
<body>

<?php include 'header.php'; ?>

<section id="galeria" data-aos="zoom-in">
  <h2>Galería</h2>
  <div class="grid galeria-grid">
    <img src="imagenes/paracas.png" alt="Paracas">
    <img src="imagenes/ica.png" alt="Ica">
    <img src="imagenes/lunahuana.png" alt="Lunahuaná">
    <img src="imagenes/cerro_azul.png" alt="Cerro Azul">
  </div>
</section>

<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init({duration:1000,once:true});</script>
</body>
</html>