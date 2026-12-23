/**
 * Parcours de l'accueil : anime le passage entre Tout, Expériences et Formations.
 * Le tri lui-même est en CSS (:has(:checked)) et marche sans ce fichier.
 */
(() => {
  "use strict";
  const bloc = document.querySelector(".parcours");
  if (!bloc || matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  const colonnes = [...bloc.querySelectorAll(".parcours-colonne")];
  const mesurer = () => colonnes.map((c) => (c.offsetWidth ? { x: c.offsetLeft, y: c.offsetTop } : null));
  let choisi = bloc.querySelector(".parcours-filtres :checked");

  bloc.addEventListener("change", ({ target }) => {
    // Position de départ : on remet l'ancien choix le temps d'une mesure
    choisi.checked = true;
    const avant = mesurer();
    target.checked = true;
    const apres = mesurer();
    choisi = target;

    colonnes.forEach((colonne, i) => {
      if (!apres[i]) return;
      colonne.getAnimations().forEach((a) => a.cancel());
      const images = avant[i]
        ? { transform: [`translate(${avant[i].x - apres[i].x}px, ${avant[i].y - apres[i].y}px)`, "none"] }
        : { opacity: [0, 1], transform: ["translateY(12px)", "none"] };
      colonne.animate(images, { duration: 450, easing: "cubic-bezier(0.22, 1, 0.36, 1)" });
    });
  });
})();
