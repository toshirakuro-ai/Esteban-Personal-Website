<div class="mobile-nav">

  <div class="top-bar">
    <div class="hamburger" id="hamburger" onclick="toggleMenu()">☰</div>

    <div class="mobile-logo">
  
  </div>

<div class="side-menu" id="sideMenu">
  <a href="index.php#" onclick="toggleMenu()">Home</a>
  <a href="page2.php#about" onclick="toggleMenu()">About</a>
  <a href="page2.php#hobbies" onclick="toggleMenu()">Hobbies</a>
  <a href="page2.php#skills" onclick="toggleMenu()">Skills</a>
  <a href="page2.php#contact" onclick="toggleMenu()">Contact</a>
  <a href="page2.php#join" onclick="toggleMenu()">Join Us</a>
  <a href="page2.php#gallery" onclick="toggleMenu()">Gallery</a>
</div>

</div>

<script>
function toggleMenu() {
  document.getElementById("sideMenu").classList.toggle("active");

  const burger = document.getElementById("hamburger");
  burger.textContent = burger.textContent === "☰" ? "✖" : "☰";
}
</script>