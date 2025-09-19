document.addEventListener("DOMContentLoaded", function () {
  gsap.registerPlugin(ScrollTrigger);

  // Existing scroll animation for cards
  gsap.from(".card", {
    scrollTrigger: {
      trigger: ".card-grid-leadership",
      start: "top 80%",
    },
    y: 50,
    opacity: 0,
    duration: 0.6,
    stagger: 0.2,
    ease: "power1.out",
  });

  // Hover animations for cards
  document.querySelectorAll(".card").forEach((card) => {
    card.addEventListener("mouseenter", () => {
      gsap.to(card, {
        scale: 1.05, // Controlled via Elementor
        y: -5, // Slight lift effect, controlled via Elementor
        boxShadow: "0 10px 20px rgba(0, 0, 0, 0.2)", // Enhanced shadow on hover
        duration: 0.3, // Controlled via Elementor
        ease: "power2.out", // Controlled via Elementor
      });
    });

    card.addEventListener("mouseleave", () => {
      gsap.to(card, {
        scale: 1,
        y: 0,
        boxShadow: "none", // Reset to Elementor-controlled shadow
        duration: 0.3,
        ease: "power2.out",
      });
    });
  });
});
