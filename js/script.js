let slides = document.querySelectorAll('.slide');
let current = 0;

function nextSlide() {
    slides[current].style.opacity = 0;
    current = (current + 1) % slides.length;
    slides[current].style.opacity = 1;
}

setInterval(nextSlide, 5000);