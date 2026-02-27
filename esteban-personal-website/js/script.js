  document.getElementById("imageInput").addEventListener("change", function(event) {
    const preview = document.getElementById("preview");
    preview.innerHTML = "";

    const file = event.target.files[0];
    if (file) {
        const img = document.createElement("img");
        img.src = URL.createObjectURL(file);
        preview.appendChild(img);
    }
});

// Gallery



const galleryImages = document.querySelectorAll(".gallery-img");

const lightbox = document.getElementById("lightbox");
const lightboxImg = document.getElementById("lightboxImg");
const closeBtn = document.getElementById("closeBtn");

galleryImages.forEach(img => {

    img.addEventListener("click", function(){
        lightbox.style.display = "flex";
        lightboxImg.src = this.src;
    });

});

closeBtn.addEventListener("click", function(){
    lightbox.style.display = "none";
});

lightbox.addEventListener("click", function(e){
    if(e.target === lightbox){
        lightbox.style.display = "none";
    }
});