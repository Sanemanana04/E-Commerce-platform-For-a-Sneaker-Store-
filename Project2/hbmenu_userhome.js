document.addEventListener('DOMContentLoaded', function() {
   const hamburger = document.getElementById("hamburger");
  const navMenu = document.getElementById("nav_links");
  const dropdownMenu = document.getElementById("dropdownMenu");


  hamburger.addEventListener("click", () => {
  navMenu.classList.toggle("show");

       // Check if the nav menu is shown (has the 'show' class)
        if (navMenu.classList.contains('show')) {
            // If the mobile menu is open, also show the dropdown menu
            dropdownMenu.style.display = 'block';
        } else {
            // If the mobile menu is closed, also hide the dropdown menu
            dropdownMenu.style.display = 'none';
        }

   });
});