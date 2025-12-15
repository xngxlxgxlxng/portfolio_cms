// ========== NAVBAR SHRINK ON SCROLL ==========
const navbar = document.querySelector(".navbar");

if (navbar) {
  window.addEventListener("scroll", () => {
    if (window.scrollY > 50) {
      navbar.style.padding = "0.5rem 2rem";
      navbar.style.background = "#111a23";
      navbar.style.boxShadow = "0 4px 18px rgba(0,0,0,0.25)";
    } else {
      navbar.style.padding = "1rem 3rem";
      navbar.style.background = "#1b2631";
      navbar.style.boxShadow = "none";
    }
  });
}

// ========== PARALLAX HERO IMAGE ==========
const hero = document.querySelector(".hero");

if (hero) {
  window.addEventListener("mousemove", (e) => {
    // subtle parallax, small values for smoother motion
    const x = (window.innerWidth / 2 - e.clientX) / 30;
    const y = (window.innerHeight / 2 - e.clientY) / 30;
    hero.style.transform = `translate(${x}px, ${y}px)`;
  });

  // optional: reset transform when mouse leaves window
  window.addEventListener("mouseleave", () => {
    hero.style.transform = "";
  });
}

// ========== SCROLL REVEAL ANIMATIONS ==========
const revealElements = document.querySelectorAll(
  ".section, .card, .skill, .edu-wrapper, .certificate-card"
);

const revealOptions = {
  threshold: 0.2,
  rootMargin: "0px 0px -50px 0px"
};

if ("IntersectionObserver" in window && revealElements.length) {
  const revealOnScroll = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add("reveal-show");
      observer.unobserve(entry.target);
    });
  }, revealOptions);

  revealElements.forEach(el => {
    el.classList.add("reveal-hidden");
    revealOnScroll.observe(el);
  });
} else {
  // fallback: show everything
  revealElements.forEach(el => el.classList.add("reveal-show"));
}

// ========== FLOATING CARD (TILT) ANIMATION ==========
document.querySelectorAll(".card").forEach(card => {
  card.style.transition = "transform 0.2s ease-out"; // smooth reset
  card.addEventListener("mousemove", (e) => {
    const rect = card.getBoundingClientRect();
    const x = e.clientX - rect.left - rect.width / 2;
    const y = e.clientY - rect.top - rect.height / 2;

    // rotate values tuned for subtlety
    const rotateX = (y / rect.height) * -10;
    const rotateY = (x / rect.width) * 10;

    card.style.transform = `translateY(-10px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
  });

  card.addEventListener("mouseleave", () => {
    card.style.transform = "translateY(0) rotateX(0) rotateY(0)";
  });
});

// ========== SMOOTH SCROLL FOR NAV LINKS ==========
document.querySelectorAll(".nav-links a").forEach(link => {
  link.addEventListener("click", (e) => {
    const href = e.target.getAttribute("href");
    if (!href || !href.startsWith("#")) return;
    const target = document.querySelector(href);
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: "smooth" });
    }
  });
});

// ========== EMAILJS CONTACT FORM ==========
if (typeof emailjs !== "undefined") {
  try {
    emailjs.init("dJLwsXCTndJ7cwo-0");
  } catch (err) {
    // ignore init errors if already initialized
  }
}

const contactForm = document.getElementById("contact-form");
if (contactForm && typeof emailjs !== "undefined") {
  contactForm.addEventListener("submit", function (e) {
    e.preventDefault();

    const nameVal = document.getElementById("name")?.value || "";
    const emailVal = document.getElementById("email")?.value || "";
    const messageVal = document.getElementById("message")?.value || "";

    // basic validation
    if (!nameVal || !emailVal || !messageVal) {
      alert("Please fill in all fields.");
      return;
    }

    emailjs.send("service_jefcy9z", "template_ng3pejc", {
      name: nameVal,
      email: emailVal,
      message: messageVal
    }).then(() => {
      alert("Message sent!");
      contactForm.reset();
    }, (err) => {
      console.error("EmailJS error:", err);
      alert("Failed to send. Try again.");
    });
  });
}
