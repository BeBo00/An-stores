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