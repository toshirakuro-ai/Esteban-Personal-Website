<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PAINTVANTA</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/nav.css">
<link rel="icon" href="images/logo.png">
</head>

<body> 

<!-- Nav -->

<header class="border-img">

  <?php include('includes/nav.php'); ?>

  <h1 class="logo-text">
    <span class="letter-p">P</span>AINT<span class="letter-v">V</span>ANTA
  </h1>

</header>

<div class="hero">
  <div class="welcome-text">Welcome to</div>
  <div>
    <span class="letter-p">P</span>AINT<span class="letter-v">V</span>ANTA
  </div>
</div>



<!-- ABOUT -->

<section id="about">

<h2>About</h2>

<p>Company Name: PaintVanta</p>
<p>Industry: Digital Art and Design</p>
<p>Website: www.paintvanta.com</p>
<p>Founder: Jameie Ryler E. Lappland</p>
<p>Established: 2025-2026</p>
</section>

<!-- HOBBIES -->

<section id="hobbies">

<h2>Hobbies</h2>
<ul>
<li>Traditional Art</li>
<li>Digital Art</li>
<li>Gaming</li>
</ul>
</section>

<!-- SKILLS -->

<section id="skills">

<h2>Skills</h2>
<ul>
<li>Digital Art</li>
<li>Character Design</li>
<li>Concept Art</li>
<li>Project Showcase</li>
<li>3D Modeling</li>
</ul>
</section>

<!-- CONTACT -->

<section id="contact">

<h2>Contact</h2>
<p>Phone: (098) 153-4107</p>
<p>Instagram: <a href="https://www.instagram.com/paintvanta" target="_blank">@paintvanta</a></p>
<p>Facebook: <a href="https://www.facebook.com/share/17rSZQYNiX/" target="_blank">PaintVanta</a></p>
</section>

<!-- JOIN -->

<section id="join">

<h2>Join the PaintVanta Community!</h2>

<p>Step into a world where creativity knows no limits.</p>
<p>Be part of a growing community of artists.</p>
<p>Follow Instagram: @paintvanta</p>
<p>Website: www.paintvanta.com</p>
<p>Phone: (098) 153-4107</p>

</section>


<!-- Scroll Top Button -->

<div id="scrollTopBtn" onclick="scrollToTop()">^</div>

<script>
let lastScroll = 0;
const scrollBtn = document.getElementById("scrollTopBtn");

window.addEventListener("scroll", function() {

  let currentScroll = window.pageYOffset;

  if (currentScroll > 50) {
    scrollBtn.style.display = "flex";

    if (currentScroll > lastScroll) {
      // Scrolling Down
      scrollBtn.innerHTML = "v";
    } else {
      // Scrolling Up
      scrollBtn.innerHTML = "^";
    }

  } else {
    scrollBtn.style.display = "none";
  }

  lastScroll = currentScroll;
});

function scrollToTop() {
  window.scrollTo({
    top: 0,
    behavior: "smooth"
  });
}
</script>

<!-- Footer -->

<?php include('includes/footer.php'); ?>

<!-- Java  -->

<script src="js/javascript.js"></script>



</body>
</html>

