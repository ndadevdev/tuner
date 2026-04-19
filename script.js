// Menu toggle
const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

menuToggle.addEventListener("click", () => {
  navLinks.classList.toggle("show");
});

// Scroll to top button
const scrollUp = document.getElementById("scrollUp");

scrollUp.addEventListener("click", (e) => {
  e.preventDefault();
  window.scrollTo({ top: 0, behavior: 'smooth' });
});

// Smooth scroll for all nav links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener("click", function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute("href"));
    if (target) {
      target.scrollIntoView({ behavior: "smooth" });
    }
    // Close navbar on mobile after click
    navLinks.classList.remove("show");
  });
});

// Scroll up button visibility
window.addEventListener("scroll", () => {
  if (window.scrollY > 400) {
    scrollUp.style.display = "inline-block";
  } else {
    scrollUp.style.display = "none";
  }
});

// Animasi saat scroll
const animatedItems = document.querySelectorAll('[data-animate]');
const animateOnScroll = () => {
  animatedItems.forEach(el => {
    const top = el.getBoundingClientRect().top;
    const trigger = window.innerHeight - 100;
    if (top < trigger) el.classList.add("active");
  });
};
window.addEventListener("scroll", animateOnScroll);
window.addEventListener("load", animateOnScroll);

// ScrollSpy Navbar
const sections = document.querySelectorAll("section");
const navLinksEls = document.querySelectorAll(".nav-links a");

const updateActiveNav = () => {
  let currentSection = "";
  sections.forEach(section => {
    const sectionTop = section.offsetTop - 120;
    if (pageYOffset >= sectionTop) {
      currentSection = section.getAttribute("id");
    }
  });

  navLinksEls.forEach(link => {
    link.classList.remove("active");
    if (link.getAttribute("href") === `#${currentSection}`) {
      link.classList.add("active");
    }
  });
};
window.addEventListener("scroll", updateActiveNav);

// === Modal Fitur ===
const fiturModal = document.getElementById("fiturModal");
const openModalBtn = document.getElementById("openFiturModal");
const closeModalBtn = document.getElementById("closeFiturModal");

openModalBtn.addEventListener("click", () => {
  fiturModal.style.display = "flex";
});

closeModalBtn.addEventListener("click", () => {
  fiturModal.style.display = "none";
});

window.addEventListener("click", (e) => {
  if (e.target == fiturModal) {
    fiturModal.style.display = "none";
  }
});
document.getElementById("toggleTheme")?.addEventListener("click", () => {
  document.body.classList.toggle("dark-mode");
});
