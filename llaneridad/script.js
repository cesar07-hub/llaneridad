function toggleMenu() {
  document.querySelector('nav ul').classList.toggle('show');
}

function mostrarSeccion(id) {
  const seccion = document.getElementById(id);
  if (!seccion) return;

  document.querySelectorAll('.seccion').forEach(sec => {
    sec.classList.remove('activa');
  });

  seccion.classList.add('activa');

  // Actualizar menú
  document.querySelectorAll('nav a').forEach(link => {
    link.classList.remove('activo');
    if (link.getAttribute('onclick')?.includes(id)) {
      link.classList.add('activo');
    }
  });
}

// Cargar sección por hash si existe
window.addEventListener('DOMContentLoaded', () => {
  const hash = window.location.hash.replace('#', '');
  if (hash) mostrarSeccion(hash);
});
