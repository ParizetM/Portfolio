/**
 * Filtres de la page Projets.
 *
 * Les filtres gardent toujours leur place dans la page. Une fois dépassés, une barre flottante
 * apparaît ; elle ouvre le même panneau en surimpression. Rien ne change de hauteur au
 * défilement : la page ne peut pas sauter.
 *
 * Classes posées sur #filters-container : filtres-depasses (barre visible), filtres-ouverts (panneau).
 */
(() => {
  "use strict";
  const bloc = document.getElementById("filters-container");
  if (!bloc) return;

  const FERMETURE = 60; // défilement, en px, qui referme le panneau
  const barre = bloc.querySelector(".barre-filtres");
  const panneau = document.getElementById("filters-content");
  const nomActif = barre.querySelector(".barre-filtres-actif");
  const calme = matchMedia("(prefers-reduced-motion: reduce)");
  const signal = window.vieDePage?.signal;

  let ouvert = false, departY = 0, largeur = innerWidth, animation = null;

  const animer = (sens) => {
    animation?.cancel();
    animation = panneau.animate(
      { opacity: [0, 1], transform: ["translateY(-10px) scale(0.98)", "none"] },
      { duration: calme.matches ? 0 : 200, easing: "cubic-bezier(0.22, 1, 0.36, 1)", direction: sens, fill: "backwards" });
    return animation;
  };

  function ranger() {
    bloc.classList.remove("filtres-ouverts");
    bloc.style.height = "";
  }

  function ouvrir() {
    if (ouvert) return;
    ouvert = true;
    departY = scrollY;
    if (!bloc.classList.contains("filtres-ouverts")) bloc.style.height = bloc.offsetHeight + "px"; // garde sa place
    bloc.classList.add("filtres-ouverts");
    barre.setAttribute("aria-expanded", "true");
    animer("normal");
  }

  function fermer() {
    if (!ouvert) return;
    ouvert = false;
    barre.setAttribute("aria-expanded", "false");
    animer("reverse").onfinish = ranger;
  }

  function suivre() {
    const bas = Math.max(barre.offsetTop + barre.offsetHeight, 92); // bas de la barre ou de la nav
    const depasse = bloc.getBoundingClientRect().bottom < bas;
    bloc.classList.toggle("filtres-depasses", depasse);
    if (!depasse || Math.abs(scrollY - departY) > FERMETURE) fermer();
  }

  barre.addEventListener("click", () => (ouvert ? fermer() : ouvrir()));
  addEventListener("scroll", suivre, { passive: true, signal });
  addEventListener("resize", () => {
    // Sur mobile, la barre d'adresse change la hauteur à chaque défilement : seule la largeur compte
    if (innerWidth !== largeur) {
      largeur = innerWidth;
      if (ouvert) { fermer(); animation.finish(); }
    }
    suivre();
  }, { signal });
  document.addEventListener("pointerdown", (e) => { if (!bloc.contains(e.target)) fermer(); }, { signal });
  document.addEventListener("keydown", (e) => {
    if (e.key !== "Escape" || !ouvert) return;
    fermer();
    barre.focus();
  }, { signal });
  document.addEventListener("contenu:change", () => {
    nomActif.textContent = panneau.querySelector("[aria-current]")?.textContent.trim() ?? "";
    fermer();
    suivre();
  }, { signal });
  suivre();
})();
