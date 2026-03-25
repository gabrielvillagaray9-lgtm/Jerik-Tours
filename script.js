// Smooth scroll para los enlaces del menú
document.querySelectorAll('header nav a').forEach(link => {
  link.addEventListener('click', function(e) {
    e.preventDefault();
    const targetId = this.getAttribute('href').substring(1);
    document.getElementById(targetId).scrollIntoView({ behavior: 'smooth' });
  });
});

// Función para autocompletar destino cuando se hace clic en un card
function seleccionarDestino(destino) {
  const select = document.getElementById('destino');
  select.value = destino;

  // Opcional: resalta el formulario visualmente
  select.scrollIntoView({ behavior: 'smooth', block: 'center' });
  select.style.transition = '0.3s';
  select.style.backgroundColor = '#00b4d8';
  setTimeout(() => {
    select.style.backgroundColor = '';
  }, 500);
}

// Efectos de aparición con AOS ya están en tu HTML
// Solo inicializa AOS si no se ha hecho
if (AOS) {
  AOS.init({
    duration: 1000,
    once: true
  });
}