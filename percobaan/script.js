document.addEventListener('DOMContentLoaded', function () {
  const navLinks = document.querySelectorAll('nav a');
  const pages = document.querySelectorAll('.page');

  navLinks.forEach(link => {
    link.addEventListener('click', function (e) {
      e.preventDefault();

      navLinks.forEach(a => a.classList.remove('active'));
      pages.forEach(page => page.classList.remove('active'));

      const targetPage = this.getAttribute('data-page');

      this.classList.add('active');
      document.getElementById(targetPage).classList.add('active');
    });
  });
});