// Elements
const menu = document.getElementById("menu");
const closeButton = document.getElementById("close-mobile");
const nav = document.getElementById("nav-mobile");
const navLinks = document.querySelectorAll(".nav-link");
const header = document.querySelector("header"); // Select header

// Open mobile menu
menu.addEventListener("click", () => {
  nav.classList.add("show");
  menu.style.display = "none"; // Hide hamburger
  document.body.style.overflow = "hidden"; // Prevent background scrolling
});

// Close mobile menu
closeButton.addEventListener("click", () => {
  nav.classList.remove("show");
  menu.style.display = ""; // Clear inline style so CSS controls visibility
  document.body.style.overflow = "auto";
});

// Close menu on link click & Smooth Scroll
navLinks.forEach((link) => {
  link.addEventListener("click", (e) => {
    // Close menu first
    nav.classList.remove("show");
    menu.style.display = ""; // Clear inline style
    document.body.style.overflow = "auto";

    // Optional: Add Smooth Scroll logic if not handled by CSS safely
    // (CSS scroll-behavior: smooth is usually enough, but this ensures menu closes first)
  });
});

// Close menu on click outside content
nav.addEventListener("click", (e) => {
  if (e.target === nav) {
    nav.classList.remove("show");
    menu.style.display = ""; // Clear inline style
    document.body.style.overflow = "auto";
  }
});

// Header Scroll Effect (Glassmorphism intensity change)
window.addEventListener("scroll", () => {
  if (window.scrollY > 50) {
    header.classList.add("scrolled");
  } else {
    header.classList.remove("scrolled");
  }

  // Active Link logic based on scroll position
  let currentPos = window.scrollY;
  const sections = document.querySelectorAll("section");
  const navItems = document.querySelectorAll("header nav a, header .mobile-nav ul li a");

  // Highlight 'home' explicitly when near top
  if (currentPos < 100) {
    navItems.forEach((link) => {
      link.classList.remove("active");
      if (link.getAttribute("href") === "#home") {
        link.classList.add("active");
      }
    });
    return;
  }

  sections.forEach((section) => {
    const sectionTop = section.offsetTop - header.offsetHeight - 50;
    const sectionHeight = section.offsetHeight;
    if (currentPos >= sectionTop && currentPos < sectionTop + sectionHeight) {
      const id = section.getAttribute("id");
      navItems.forEach((link) => {
        link.classList.remove("active");
        if (link.getAttribute("href") === `#${id}`) {
          link.classList.add("active");
        }
      });
    }
  });
});

// Contact Form Submission (AJAX)
const contactForm = document.getElementById("contactForm");
const contactFormStatus = document.getElementById("contactFormStatus");

if (contactForm) {
  contactForm.addEventListener("submit", async (e) => {
    e.preventDefault();

    const formData = new FormData(contactForm);
    const submitBtn = contactForm.querySelector(".btn-submit");
    const originalBtnText = submitBtn.innerHTML;

    // Loading state
    submitBtn.disabled = true;
    submitBtn.innerHTML = "<span>Sending...</span>";
    contactFormStatus.innerHTML = "";

    try {
      const response = await fetch("./includes/handlers/contact.php", {
        method: "POST",
        body: formData,
      });

      const result = await response.json();

      if (result.status === "success") {
        contactFormStatus.innerHTML = `<p style="color: #00dc82; margin-top: 15px; font-weight: 600;">${result.message}</p>`;
        contactForm.reset();
      } else {
        contactFormStatus.innerHTML = `<p style="color: #ff6492; margin-top: 15px; font-weight: 600;">${result.message}</p>`;
      }
    } catch (error) {
      contactFormStatus.innerHTML = `<p style="color: #ff6492; margin-top: 15px; font-weight: 600;">Network error. Please try again later.</p>`;
    } finally {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalBtnText;
    }
  });
}