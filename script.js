// File script.js BARU
document.addEventListener("DOMContentLoaded", () => {
  // Hanya untuk membuat menu navigasi aktif (bold)
  const currentLocation = location.href;
  const menuItems = document.querySelectorAll('nav a');
  
  menuItems.forEach(item => {
    // Cek jika link-nya sama persis
    if (item.href === currentLocation) {
      item.classList.add('active');
    }
  });

  // SEMUA kode localStorage, login, logout, dan redirect DIHAPUS
  // karena sekarang diurus oleh PHP.
});