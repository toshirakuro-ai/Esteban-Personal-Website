<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PAINTVANTA</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/nav.css">
<link rel="stylesheet" href="css/upload.css">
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

</section>

<!-- U -->
<div class="container">

<h2 class="title">Upload Image</h2>

<form action="maintenance.php" method="POST" enctype="multipart/form-data" class="upload-box">

<label class="file-label">
Choose Image
<input type="file" name="image" id="imageInput" accept="image/*" required>
</label>

<button type="submit" name="submit" class="upload-btn">
Upload Image
</button>

</form>

<div id="preview"></div>

</div>

<script src="js/script.js"></script>


<div class="gallery-section">

<img src="images/art.png" class="gallery-img" alt="Art 1">

</div>

<!-- Lightbox Viewer -->
 
<div id="lightbox">
    <span id="closeBtn">×</span>
    <img id="lightboxImg">
</div>
  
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

