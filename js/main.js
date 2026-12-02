/* =========================================================
   La Galerie — scripts
   ========================================================= */

document.addEventListener("DOMContentLoaded", () => {

  /* ---------- Menu mobile ---------- */
  const toggle = document.querySelector(".nav-toggle");
  const nav = document.getElementById("main-nav");

  if (toggle && nav) {
    const setOpen = (open) => {
      toggle.setAttribute("aria-expanded", String(open));
      nav.classList.toggle("is-open", open);
    };

    toggle.addEventListener("click", () => {
      setOpen(toggle.getAttribute("aria-expanded") !== "true");
    });

    // Ferme le menu après un clic sur un lien ou avec Échap
    nav.addEventListener("click", (e) => {
      if (e.target.closest("a")) setOpen(false);
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") setOpen(false);
    });
  }

  /* ---------- Ombre de l'en-tête au défilement ---------- */
  const header = document.querySelector(".site-header");
  if (header) {
    const onScroll = () => header.classList.toggle("is-scrolled", window.scrollY > 10);
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  /* ---------- Apparition au défilement ---------- */
  const revealTargets = document.querySelectorAll(".event-card, .infos-col, .newsletter > *");
  if ("IntersectionObserver" in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });

    revealTargets.forEach((el, i) => {
      el.classList.add("reveal");
      el.style.transitionDelay = `${(i % 3) * 100}ms`;
      observer.observe(el);
    });
  }

  /* ---------- Newsletter ----------
     L'inscription est envoyée par le script d'Infomaniak (webform_index.js),
     qui affiche lui-même le message de succès ou ses erreurs.
     Ici on vérifie seulement l'adresse avant de le laisser faire. */
  const form = document.getElementById("newsletter-form");
  if (form) {
    const input = form.querySelector("input[type=email]");
    const message = form.querySelector(".form-message");
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    input.addEventListener("input", () => {
      input.removeAttribute("aria-invalid");
      message.textContent = "";
      message.className = "form-message";
    });

    form.addEventListener("submit", (e) => {
      if (emailPattern.test(input.value.trim())) return; // adresse valide : Infomaniak prend le relais

      // adresse invalide : on bloque l'envoi, y compris le script Infomaniak (stopPropagation)
      e.preventDefault();
      e.stopPropagation();
      input.setAttribute("aria-invalid", "true");
      message.textContent = "Merci d'entrer une adresse e-mail valide.";
      message.className = "form-message is-error";
      input.focus();
    });
  }

});
