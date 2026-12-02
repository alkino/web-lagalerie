/* =========================================================
   La Galerie — page agenda (evenements.php)
   1. Calendrier : flèches mois précédent / suivant
   2. Liste : chargement du lot suivant quand on arrive en bas
   3. Clic sur un jour du calendrier : défile jusqu'à ses activités
   ========================================================= */
document.addEventListener("DOMContentLoaded", () => {

  const liste = document.getElementById("agenda-liste");
  let lienSuite = document.getElementById("agenda-suite");
  let chargementEnCours = null;

  /* ---------- 1. Navigation entre les mois ---------- */
  const mois = [...document.querySelectorAll(".calendar-month")];
  let moisAffiche = 0;

  function afficherMois(index) {
    moisAffiche = Math.max(0, Math.min(mois.length - 1, index));
    mois.forEach((m, i) => { m.hidden = i !== moisAffiche; });
    // pas de flèche « précédent » sur le premier mois, ni « suivant » sur le dernier
    mois[moisAffiche].querySelector('[data-sens="-1"]').disabled = moisAffiche === 0;
    mois[moisAffiche].querySelector('[data-sens="1"]').disabled = moisAffiche === mois.length - 1;
  }

  document.querySelectorAll(".calendar-nav").forEach((bouton) => {
    bouton.addEventListener("click", () => {
      afficherMois(moisAffiche + Number(bouton.dataset.sens));
      mois[moisAffiche].querySelector(".calendar-nav:not(:disabled)")?.focus();
    });
  });
  if (mois.length) afficherMois(0);

  /* ---------- 2. Chargement au fil du défilement ---------- */

  // Charge le lot suivant ; renvoie false s'il n'y a plus rien à charger
  function chargerSuite() {
    if (!lienSuite) return Promise.resolve(false);
    if (chargementEnCours) return chargementEnCours; // déjà en route : on attend le même

    lienSuite.textContent = "Chargement…";
    chargementEnCours = fetch(`evenements.php?fragment=1&page=${lienSuite.dataset.page}`)
      .then((reponse) => {
        if (!reponse.ok) throw new Error(reponse.status);
        const suivante = reponse.headers.get("X-Page-Suivante");
        return reponse.text().then((html) => {
          liste.insertAdjacentHTML("beforeend", html);
          if (suivante) {
            lienSuite.dataset.page = suivante;
            lienSuite.href = `evenements.php?page=${suivante}`;
            lienSuite.textContent = "Voir plus";
          } else {
            lienSuite.remove();
            lienSuite = null;
          }
          return true;
        });
      })
      .catch(() => {
        // en cas d'erreur, le lien « Voir plus » reste utilisable à la main
        if (lienSuite) lienSuite.textContent = "Voir plus";
        return false;
      })
      .finally(() => { chargementEnCours = null; });

    return chargementEnCours;
  }

  /* Pendant un saut vers une ancre de la page (ex. « Contact » → #contact, en bas),
     la page défile devant le lien « Voir plus » : sans pause, un lot se chargerait,
     repousserait la destination plus bas, et on ne l'atteindrait jamais. */
  let enPause = false;
  let finDePause = null;

  function pauserPendantLeSaut() {
    enPause = true;
    clearTimeout(finDePause);
    const reprendre = () => { enPause = false; clearTimeout(finDePause); };
    window.addEventListener("scrollend", reprendre, { once: true }); // fin du défilement
    finDePause = setTimeout(reprendre, 2000);                       // filet de sécurité (navigateurs sans « scrollend »)
  }

  document.addEventListener("click", (e) => {
    const lien = e.target.closest("a[href*='#']");
    if (lien && lien.hash && lien.pathname === location.pathname) pauserPendantLeSaut();
  });
  if (location.hash) pauserPendantLeSaut(); // page ouverte directement sur une ancre

  if (lienSuite && "IntersectionObserver" in window) {
    // on charge un peu avant d'arriver tout en bas (rootMargin)
    const observateur = new IntersectionObserver((entrees) => {
      if (enPause) return;
      if (entrees.some((e) => e.isIntersecting)) {
        chargerSuite().then(() => {
          if (lienSuite) { observateur.unobserve(lienSuite); observateur.observe(lienSuite); } // relance si encore visible
        });
      }
    }, { rootMargin: "400px" });
    observateur.observe(lienSuite);

    lienSuite.addEventListener("click", (e) => {
      e.preventDefault();
      chargerSuite();
    });
  }

  /* ---------- 3. Clic sur un jour du calendrier ---------- */

  // La liste est triée par date de début : tout ce qui commence avant ou ce jour-là est chargé
  // dès que le dernier élément commence après cette date (ou qu'il n'y a plus rien à charger).
  function chargeJusqua(date) {
    const items = liste.querySelectorAll(".agenda-item");
    return !lienSuite || (items.length && items[items.length - 1].dataset.debut > date);
  }

  const aLieuCeJour = (item, date) => item.dataset.debut <= date && date <= item.dataset.fin;

  async function allerAuJour(date) {
    while (!chargeJusqua(date)) {
      if (!(await chargerSuite())) break;
    }
    const cible = [...liste.querySelectorAll(".agenda-item")].find((it) => aLieuCeJour(it, date));
    if (!cible) return;

    cible.scrollIntoView({ behavior: "smooth", block: "start" });

    // met en évidence toutes les activités du jour
    liste.querySelectorAll(".agenda-item.is-target").forEach((it) => it.classList.remove("is-target"));
    liste.querySelectorAll(".agenda-item").forEach((it) => {
      if (aLieuCeJour(it, date)) it.classList.add("is-target");
    });
  }

  document.querySelectorAll(".calendar-day.has-events").forEach((jour) => {
    jour.addEventListener("click", () => {
      document.querySelectorAll(".calendar-day.is-selected").forEach((j) => j.classList.remove("is-selected"));
      jour.classList.add("is-selected");
      allerAuJour(jour.dataset.date);
    });
  });
});
