<div class="mobile-nav">

  <div class="top-bar">
    <div class="hamburger" id="hamburger" onclick="toggleMenu()">☰</div>

    <div class="mobile-logo">
  
  </div>

<div class="side-menu" id="sideMenu" >
  <a href="index.php#" onclick="toggleMenu()">Home</a>
  <a href="index.php#about" onclick="toggleMenu()">About</a>
  <a href="index.php#hobbies" onclick="toggleMenu()">Hobbies</a>
  <a href="index.php#skills" onclick="toggleMenu()">Skills</a>
  <a href="index.php#contact" onclick="toggleMenu()">Contact</a>
  <a href="index.php#bootstrap" onclick="toggleMenu()">Bootstrap</a>
  <a href="index.php#javascript" onclick="toggleMenu()">JavaScript</a>
</div>

</div>

<script>
function toggleMenu() {
  document.getElementById("sideMenu").classList.toggle("active");

  const burger = document.getElementById("hamburger");
  burger.textContent = burger.textContent === "☰" ? "✖" : "☰";
}
</script>