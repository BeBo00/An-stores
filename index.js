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


const fadeElements = document.querySelectorAll('.fade-element');
const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('show');
    }
    else {
      entry.target.classList.remove('show')
    }
  });
});
fadeElements.forEach(el => observer.observe(el));

document.getElementById("myButton").addEventListener("click", function () {
  window.location.href = "index.html";



});