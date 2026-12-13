document.documentElement.style.scrollBehavior = 'smooth';
const hamburger = document.getElementById("hamburger");
const navLinks = document.getElementById("navLinks");

// عند الضغط على زر الهامبورجر
hamburger.addEventListener("click", () => {
    navLinks.classList.toggle("open");


    if (navLinks.classList.contains("open")) {
        hamburger.innerText = "✕";
    }
    else {
        hamburger.innerText = "☰";
    }
});


document.addEventListener("click", (e) => {

    if (!navLinks.contains(e.target) && !hamburger.contains(e.target)) {

        navLinks.classList.remove("open");
        hamburger.innerText = ("☰");
    }


});

function previewImage(event) {
  const input = event.target;
  const preview = document.getElementById('imagePreview');

  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      preview.src = e.target.result;
      preview.style.display = "block";
    }
    reader.readAsDataURL(input.files[0]); // يحول الملف ل base64 عشان يعرضه
  }
}