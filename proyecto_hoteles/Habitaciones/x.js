function toggleDropdown(button) {
  const content = button.nextElementSibling; // Obtiene el div de contenido
  content.classList.toggle('show');
}