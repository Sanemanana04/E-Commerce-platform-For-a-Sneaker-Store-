
document.addEventListener('DOMContentLoaded', function() {
   const hamburger = document.getElementById("hamburger");
  const navMenu = document.getElementById("nav_links");

  hamburger.addEventListener("click", () => {
  navMenu.classList.toggle("show");

   });
});
        
