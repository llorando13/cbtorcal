import "./bootstrap";
import Alpine from "alpinejs";

window.Alpine = Alpine;
Alpine.start();

let index = 0;

function updateCarousel() {
  const track = document.getElementById("carousel-track");
  track.style.transform = `translateX(-${index * 100}%)`;
}

function nextSlide() {
  const total = document.querySelectorAll("#carousel-track > div").length;
  index = (index + 1) % total;
  updateCarousel();
}

function prevSlide() {
  const total = document.querySelectorAll("#carousel-track > div").length;
  index = (index - 1 + total) % total;
  updateCarousel();
}

// 👇 ESTO ES LO QUE TE FALTA
window.nextSlide = nextSlide;
window.prevSlide = prevSlide;
