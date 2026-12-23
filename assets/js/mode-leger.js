/**
 * Mode léger : retire les effets coûteux (flou, réfraction) quand l'appareil ne suit pas.
 *
 * - D'office si l'appareil est très modeste ou si l'économie de données est activée.
 * - Sinon dès que les animations passent sous 25 images/s : elles signalent la durée de chaque
 *   image avec window.modeLeger.image(ms).
 * Le choix est gardé jusqu'à la fermeture de l'onglet. Les styles sont sous html.leger.
 */
window.modeLeger = (() => {
  "use strict";
  const CLE = "mode-leger", LENTE = 40, FENETRE = 40, SEUIL = 20;
  const recentes = [];
  const mode = {
    actif: false,
    activer() {
      mode.actif = true;
      document.documentElement.classList.add("leger");
      try { sessionStorage.setItem(CLE, "1"); } catch { /* sans gravité */ }
    },
    image(ms) {
      if (mode.actif || ms > 250) return; // au-delà : onglet en pause, pas une lenteur
      recentes.push(ms > LENTE);
      if (recentes.length > FENETRE) recentes.shift();
      if (recentes.filter(Boolean).length >= SEUIL) mode.activer();
    },
  };
  let memoire = null;
  try { memoire = sessionStorage.getItem(CLE); } catch { /* sans gravité */ }
  if (memoire || navigator.connection?.saveData || navigator.hardwareConcurrency <= 2 || navigator.deviceMemory <= 2) mode.activer();
  return mode;
})();
