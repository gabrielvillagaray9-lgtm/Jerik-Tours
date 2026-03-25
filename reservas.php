<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reservas - Jerik Tours</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="estilos.css">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
</head>
<body>

<?php include 'header.php'; ?>

<section id="reserva" style="background: url('imagenes/playa_form.jpg') center/cover no-repeat; padding: 60px 20px;" data-aos="fade-up">
  <div style="background-color: rgba(0,180,216,0.85); padding: 40px; max-width: 500px; margin: auto; border-radius: 15px; color: white;">
    <h2 style="text-align:center; font-size: 2rem; margin-bottom: 20px;">Reserva tu aventura</h2>
    <form action="backend/reservar.php" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
      <input type="text" name="nombre" placeholder="👤 Nombre" required style="padding: 12px; border-radius: 8px; border: none;"/>
      <input type="email" name="email" placeholder="✉️ Correo" required style="padding: 12px; border-radius: 8px; border: none;"/>
      <select id="destino" name="destino" required style="padding: 12px; border-radius: 8px; border: none;">
        <option value="" disabled selected>🏖️ Selecciona un destino</option>
        <option value="Paracas">Paracas</option>
        <option value="Ica">Ica</option>
        <option value="Lunahuaná">Lunahuaná</option>
        <option value="Cerro Azul">Cerro Azul</option>
      </select>
      <input type="date" name="fecha" required style="padding: 12px; border-radius: 8px; border: none;"/>
      <input type="number" name="personas" placeholder="👥 Personas" required min="1" style="padding: 12px; border-radius: 8px; border: none;"/>
      <button type="submit" style="background: linear-gradient(45deg,#00b4d8,#0096c7); color:white; font-size:1.2rem; padding: 15px; border:none; border-radius: 10px; cursor:pointer; transition: transform 0.3s;">
        Reservar Ahora
      </button>
    </form>
  </div>
</section>

<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init({duration:1000,once:true});</script>
</body>
</html>