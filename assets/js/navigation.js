document.addEventListener('DOMContentLoaded', function() {
  const menuItems = document.querySelectorAll('.primary-menu li.menu-item-has-children > a');

  menuItems.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();

      const parentLi = this.parentElement;

      // Close other open submenus (optional)
      document.querySelectorAll('.primary-menu li.menu-item-has-children.submenu-open').forEach(openItem => {
        if (openItem !== parentLi) {
          openItem.classList.remove('submenu-open');
        }
      });

      // Toggle current submenu
      parentLi.classList.toggle('submenu-open');
    });
  });

  // Optional: close submenu if clicking outside
  document.addEventListener('click', function(e) {
    if (!e.target.closest('.primary-menu')) {
      document.querySelectorAll('.primary-menu li.menu-item-has-children.submenu-open').forEach(openItem => {
        openItem.classList.remove('submenu-open');
      });
    }
  });
});