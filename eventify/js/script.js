document.addEventListener("DOMContentLoaded", () => {
  const cards = document.querySelectorAll(".event-card");
  cards.forEach(card => {
    card.addEventListener("mouseenter", () => card.style.opacity = "0.96");
    card.addEventListener("mouseleave", () => card.style.opacity = "1");
  });
});
