<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PAINTVANTA</title>
<link rel="stylesheet" href="style.css">
 <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
<link rel="icon" href="images/logo.png">
</head>
<body> 

<!-- Nav -->



  <?php include('includes/nav.php'); ?>


<br>

<div class="hero">
  <div class="welcome-text">WELCOME TO </div>
  <div>
    <span>MY</span> <span class="letter-v">WEBSITE</span>
  
  </div>
</div>
</div>
<br>
<header>
 <div class="hex-wrap">
      <div class="hex">
        <img src="assets/images/me.png" alt="Profile Picture">
      </div>
    </div>
</header>

<!-- ABOUT -->

<section id="about">

<h2>About</h2>
<p>Name: James Ryan Esteban</p>
<p>Birthday:10/10/03</p>
<p>Height:177cm</p>
<p>Type Blood:B</p>
</section>

<!-- HOBBIES -->

<section id="hobbies">

<h2>Hobbies</h2>
<ul>
<li>Traditional Art</li>
<li>Digital Art</li>
<li>Building</li>
<li>Puzzles</li>
<li>Gaming</li>
</ul>
</section>

<!-- SKILLS -->

<section id="skills">

<h2>Skills</h2>
<ul>
<li>Character Design</li>
<li>Project Showcase</li>
<li>Digital Art</li>
<li>Concept Art</li>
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

</section>

<section> 
  <?php include('includes/section.php'); ?>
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

<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>



</body>
</html>

