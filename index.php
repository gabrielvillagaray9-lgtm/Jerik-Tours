<?php echo "PRUEBA"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jerik Tours</title>

<!-- Fuentes y CSS -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="estilos.css">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

</head>
<body>

<?php include 'header.php'; ?>

<!-- HERO -->
<section class="hero" id="inicio">
  <div class="hero-overlay" data-aos="fade-down">
    <h1>Viaja a los destinos más hermosos del Perú</h1>
    <p>Aventuras únicas en playas y naturaleza</p>
    <button onclick="document.getElementById('reserva').scrollIntoView({behavior: 'smooth'});">Reservar Ahora</button>
  </div>
</section>

<!-- DESTINOS -->
<section id="destinos">
  <h2 data-aos="fade-up">Destinos Populares</h2>
  <div class="grid">

    <!-- Paracas -->
    <div class="card" onclick="document.getElementById('reserva').scrollIntoView({behavior:'smooth'});" data-aos="fade-up" data-aos-delay="100">
      <img src="imagenes/paracas.png" alt="Paracas">
      <div class="info">
        <h3>Paracas</h3>
        <p>Paseos en bote y naturaleza</p>
        <p class="precio">Desde $50</p>
        <button onclick="document.getElementById('reserva').scrollIntoView({behavior:'smooth'});">Reservar</button>
      </div>
    </div>

    <!-- Ica -->
    <div class="card" onclick="document.getElementById('reserva').scrollIntoView({behavior:'smooth'});" data-aos="fade-up" data-aos-delay="200">
      <img src="imagenes/ica.png" alt="Ica">
      <div class="info">
        <h3>Ica</h3>
        <p>Buggy y sandboard</p>
        <p class="precio">Desde $40</p>
        <button onclick="document.getElementById('reserva').scrollIntoView({behavior:'smooth'});">Reservar</button>
      </div>
    </div>

    <!-- Lunahuaná -->
    <div class="card" onclick="document.getElementById('reserva').scrollIntoView({behavior:'smooth'});" data-aos="fade-up" data-aos-delay="300">
      <img src="imagenes/lunahuana.png" alt="Lunahuaná">
      <div class="info">
        <h3>Lunahuaná</h3>
        <p>Canotaje y aventura</p>
        <p class="precio">Desde $60</p>
        <button onclick="document.getElementById('reserva').scrollIntoView({behavior:'smooth'});">Reservar</button>
      </div>
    </div>

    <!-- Cerro Azul -->
    <div class="card" onclick="document.getElementById('reserva').scrollIntoView({behavior:'smooth'});" data-aos="fade-up" data-aos-delay="400">
      <img src="imagenes/cerro_azul.png" alt="Cerro Azul">
      <div class="info">
        <h3>Cerro Azul</h3>
        <p>Playas hermosas</p>
        <p class="precio">Desde $45</p>
        <button onclick="document.getElementById('reserva').scrollIntoView({behavior:'smooth'});">Reservar</button>
      </div>
    </div>

    <!-- Islas Ballestas -->
    <div class="card" onclick="document.getElementById('reserva').scrollIntoView({behavior:'smooth'});" data-aos="fade-up" data-aos-delay="500">
      <img src="imagenes/islas_ballestas.png" alt="Islas Ballestas">
      <div class="info">
        <h3>Islas Ballestas</h3>
        <p>Fauna y paisajes únicos</p>
        <p class="precio">Desde $55</p>
        <button onclick="document.getElementById('reserva').scrollIntoView({behavior:'smooth'});">Reservar</button>
      </div>
    </div>

    <!-- Azpitia -->
    <div class="card" onclick="document.getElementById('reserva').scrollIntoView({behavior:'smooth'});" data-aos="fade-up" data-aos-delay="600">
      <img src="imagenes/azpitia.png" alt="Azpitia">
      <div class="info">
        <h3>Azpitia</h3>
        <p>Aventura y naturaleza</p>
        <p class="precio">Desde $48</p>
        <button onclick="document.getElementById('reserva').scrollIntoView({behavior:'smooth'});">Reservar</button>
      </div>
    </div>

    <!-- Caral -->
    <div class="card" onclick="document.getElementById('reserva').scrollIntoView({behavior:'smooth'});" data-aos="fade-up" data-aos-delay="700">
      <img src="imagenes/caral.png" alt="Caral">
      <div class="info">
        <h3>Caral</h3>
        <p>Ciudadela histórica</p>
        <p class="precio">Desde $65</p>
        <button onclick="document.getElementById('reserva').scrollIntoView({behavior:'smooth'});">Reservar</button>
      </div>
    </div>

  </div>
</section>

<!-- FORMULARIO RESERVA -->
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
        <option value="Islas Ballestas">Islas Ballestas</option>
        <option value="Azpitia">Azpitia</option>
        <option value="Caral">Caral</option>
      </select>
      <input type="date" name="fecha" required style="padding: 12px; border-radius: 8px; border: none;"/>
      <input type="number" name="personas" placeholder="👥 Personas" required min="1" style="padding: 12px; border-radius: 8px; border: none;"/>
      <button type="submit" style="background: linear-gradient(45deg,#00b4d8,#0096c7); color:white; font-size:1.2rem; padding: 15px; border:none; border-radius: 10px; cursor:pointer; transition: transform 0.3s;">
        Reservar Ahora
      </button>
    </form>
  </div>
</section>

<!-- TESTIMONIOS -->
<section id="testimonios" data-aos="fade-up">
  <h2>Opiniones de viajeros</h2>
  <div class="grid testimonios-grid">
  <div class="review"><p>"¡La experiencia en Paracas fue inolvidable!"</p><strong>- Ana R.</strong></div>
  <div class="review"><p>"Excelente atención y organización."</p><strong>- Luis M.</strong></div>
  <div class="review"><p>"Los guías fueron muy profesionales y atentos."</p><strong>- Carla S.</strong></div>
  <div class="review"><p>"Recomiendo totalmente el tour a Lunahuaná."</p><strong>- Jorge P.</strong></div>
  <div class="review"><p>"Todo estuvo perfecto, desde la reserva hasta el viaje."</p><strong>- Diana L.</strong></div>
  <div class="review"><p>"Viajar con Jerik Tours fue una experiencia segura y divertida."</p><strong>- Pablo F.</strong></div>
  <div class="review"><p>"Las Islas Ballestas son impresionantes, volveré seguro."</p><strong>- Natalia C.</strong></div>
  <div class="review"><p>"Me encantó la comida local que nos recomendaron."</p><strong>- Andrés V.</strong></div>
  <div class="review"><p>"Muy buena relación calidad-precio en todos los tours."</p><strong>- Valeria T.</strong></div>
  <div class="review"><p>"La experiencia de sandboard en Ica fue increíble."</p><strong>- Sebastián R.</strong></div>
  <div class="review"><p>"Los paisajes de Cerro Azul son hermosos."</p><strong>- Gabriela M.</strong></div>
  <div class="review"><p>"Reserva fácil y rápida, excelente servicio."</p><strong>- Diego H.</strong></div>
  <div class="review"><p>"El transporte cómodo y seguro, nada que reclamar."</p><strong>- Laura S.</strong></div>
  <div class="review"><p>"El tour de Caral me fascinó, aprendí mucho."</p><strong>- Mario C.</strong></div>
  <div class="review"><p>"Los hoteles recomendados fueron perfectos."</p><strong>- Claudia P.</strong></div>
  <div class="review"><p>"La atención al cliente siempre fue amable y rápida."</p><strong>- Fernando G.</strong></div>
  <div class="review"><p>"Recomiendo Azpitia para quienes aman la naturaleza."</p><strong>- Paula R.</strong></div>
  <div class="review"><p>"Las actividades acuáticas en Paracas fueron increíbles."</p><strong>- Camila N.</strong></div>
  <div class="review"><p>"Muy buena organización del itinerario."</p><strong>- Juan L.</strong></div>
  <div class="review"><p>"Todo salió según lo planeado, sin contratiempos."</p><strong>- Mariana F.</strong></div>
  <div class="review"><p>"Excelente relación con los guías locales."</p><strong>- Ricardo T.</strong></div>
  <div class="review"><p>"El tour familiar fue muy divertido, mis hijos lo disfrutaron."</p><strong>- Sonia V.</strong></div>
  <div class="review"><p>"Islas Ballestas es un lugar mágico, muy recomendado."</p><strong>- Emilio R.</strong></div>
  <div class="review"><p>"Los paisajes de Lunahuaná son increíbles para fotos."</p><strong>- Valentina S.</strong></div>
  <div class="review"><p>"Todo el equipo fue muy atento y profesional."</p><strong>- Javier P.</strong></div>
  <div class="review"><p>"Excelente experiencia gastronómica durante el tour."</p><strong>- Karla M.</strong></div>
  <div class="review"><p>"Me encantó el tour a Caral, historia y naturaleza juntas."</p><strong>- Roberto H.</strong></div>
  <div class="review"><p>"Muy recomendable para viajes en pareja."</p><strong>- Andrea F.</strong></div>
  <div class="review"><p>"Viaje organizado sin estrés y con mucha diversión."</p><strong>- Manuel C.</strong></div>
  <div class="review"><p>"Gracias a Jerik Tours mi primera vez en Perú fue perfecta."</p><strong>- Elena V.</strong></div>
  <div class="review"><p>"Volvería a contratar cualquier tour con ellos."</p><strong>- Nicolás T.</strong></div>
</div>
</section>

<!-- GALERÍA -->
<section id="galeria" data-aos="zoom-in">
  <h2>Galería</h2>
  <div class="grid galeria-grid">

    <!-- Paracas -->
    <img src="imagenes/paracas.png" alt="Paracas">
    <img src="imagenes/paracas1.png" alt="Paracas">
    <img src="imagenes/paracas2.png" alt="Paracas">

    <!-- Ica -->
    <img src="imagenes/ica.png" alt="Ica">
    <img src="imagenes/ica1.png" alt="Ica">
    <img src="imagenes/ica2.png" alt="Ica">

    <!-- Lunahuaná -->
    <img src="imagenes/lunahuana.png" alt="Lunahuaná">
    <img src="imagenes/lunahuana1.png" alt="Lunahuaná">
    <img src="imagenes/lunahuana2.png" alt="Lunahuaná">

    <!-- Cerro Azul -->
    <img src="imagenes/cerro_azul.png" alt="Cerro Azul">
    <img src="imagenes/cerro_azul1.png" alt="Cerro Azul">
    <img src="imagenes/cerro_azul2.png" alt="Cerro Azul">

    <!-- Islas Ballestas -->
    <img src="imagenes/islas_ballestas.png" alt="Islas Ballestas">
    <img src="imagenes/islas_ballestas1.png" alt="Islas Ballestas">
    <img src="imagenes/islas_ballestas2.png" alt="Islas Ballestas">

    <!-- Azpitia -->
    <img src="imagenes/azpitia.png" alt="Azpitia">
    <img src="imagenes/azpitia1.png" alt="Azpitia">
    <img src="imagenes/azpitia2.png" alt="Azpitia">

    <!-- Caral -->
    <img src="imagenes/caral.png" alt="Caral">
    <img src="imagenes/caral1.png" alt="Caral">
    <img src="imagenes/caral2.png" alt="Caral">

  </div>
</section>

<!-- CONTACTO -->
<section id="contacto" data-aos="fade-up">
  <h2>Contacto</h2>
  <p>Representante: Jhon Sulca</p>
  <p>WhatsApp: <a href="https://wa.me/51951593044" target="_blank">951 593 044</a></p>
  <p>Instagram: <a href="https://instagram.com/jeriktours" target="_blank">@jeriktours</a></p>
  <p>Facebook: <a href="https://facebook.com/JerikTours" target="_blank">Jerik Tours</a></p>
</section>

<!-- WhatsApp flotante -->
<a href="https://wa.me/51951593044" class="whatsapp" target="_blank">💬</a>

<!-- Scripts -->
<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 1000, once: true });

  // Scroll suave para todos los enlaces del header
  document.querySelectorAll('header nav a[href^="#"]').forEach(link => {
    link.addEventListener('click', function(e){
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      target.scrollIntoView({behavior:'smooth'});
    });
  });
</script>

</body>
</html>