<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Opiniones - Jerik Tours</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="estilos.css">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
</head>
<body>

<?php include 'header.php'; ?>

<section id="testimonios" data-aos="fade-up">
  <h2>Opiniones de viajeros</h2>
  <div class="grid testimonios-grid">
    <div class="review" data-aos="fade-right">
      <p>"El tour a Paracas fue una experiencia inolvidable, lo recomiendo mucho."</p>
      <strong>- María P.</strong>
    </div>
    <div class="review" data-aos="fade-left">
      <p>"Excelente organización y atención personalizada."</p>
      <strong>- Carlos M.</strong>
    </div>
  </div>
</section>

<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init({duration:1000,once:true});</script>
</body>
</html>