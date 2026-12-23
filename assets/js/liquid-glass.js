/**
 * Liquid Glass
 *
 * Usage : ajouter la classe "liquid-glass" à un élément. Tout est automatique,
 * y compris pour les éléments ajoutés ou redimensionnés après coup.
 *
 * Deux couches :
 * - CSS (styles.css) : flou, teinte, reflets du bord. Fonctionne dans tous les navigateurs.
 * - JS (ce fichier) : réfraction du fond sur le bord bombé du verre. Chromium uniquement,
 *   seul moteur qui accepte un filtre SVG dans backdrop-filter. Ailleurs, le CSS suffit.
 *
 * Principe : le bord du verre est un biseau convexe. Pour chaque pixel du biseau, la loi de
 * Snell donne le décalage du fond vu à travers. Ces décalages sont stockés dans une image
 * (rouge = x, vert = y) lue par feDisplacementMap. Le centre, plat, ne déforme rien.
 *
 * Pas de réfraction pour :
 * - un verre posé sur un autre verre (il ne « voit » pas le fond de la page) ;
 * - un élément avec data-glass="leger" (utile quand il y en a beaucoup, ou s'ils sont animés).
 *
 * API : window.liquidGlassManager
 * - applyEffect(element)  : applique l'effet, même sans la classe
 * - removeEffect(element) : le retire
 * - destroy()             : retire tout
 */
(() => {
  "use strict";

  const REGLAGES = {
    biseau: 22,       // largeur du bord bombé, en px
    epaisseur: 26,    // épaisseur du verre : plus elle est grande, plus le bord dévie
    indice: 1.5,      // indice de réfraction du verre
    dispersion: 0.06, // écart entre rouge et bleu sur le bord (0 = aucun)
  };
  const VERRES = ".liquid-glass, .liquid-glass-surface, .glass-card";
  const SVG = "http://www.w3.org/2000/svg";

  // Safari et Firefox acceptent la syntaxe sans l'afficher : CSS.supports ne suffit pas
  const refractionPossible =
    /Chrom(e|ium)\//.test(navigator.userAgent) && CSS.supports("backdrop-filter", "url(#a)");

  /* ---------- Optique ---------- */

  // Décalage du fond selon la position dans le biseau (0 = bord extérieur, 1 = zone plate)
  const PAS = 128;
  const profil = Array.from({ length: PAS + 1 }, (_, i) => {
    const t = Math.max(i / PAS, 0.002);
    const hauteur = (x) => (1 - (1 - x) ** 4) ** 0.25;
    const pente = (hauteur(Math.min(t + 0.001, 1)) - hauteur(t - 0.001)) / 0.002;
    const incidence = Math.atan(pente);
    const refraction = Math.asin(Math.sin(incidence) / REGLAGES.indice);
    return Math.tan(incidence - refraction);
  });
  profil[PAS] = 0;
  const profilMax = Math.max(...profil);

  // Carte des décalages pour un rectangle arrondi de taille l x h et de rayon r
  // courbe : force de 1 (bord) à 0 (zone plate), si l'on ne veut pas du profil de Snell
  function dessinerCarte(l, h, r, largeurBiseau = REGLAGES.biseau, courbe = null) {
    const canvas = document.createElement("canvas");
    canvas.width = l;
    canvas.height = h;
    const ctx = canvas.getContext("2d");
    const image = ctx.createImageData(l, h);
    const biseau = Math.min(largeurBiseau, l / 2, h / 2);

    for (let y = 0, i = 0; y < h; y++) {
      for (let x = 0; x < l; x++, i += 4) {
        const px = x + 0.5 - l / 2;
        const py = y + 0.5 - h / 2;
        const qx = Math.abs(px) - (l / 2 - r);
        const qy = Math.abs(py) - (h / 2 - r);

        // Distance au bord et direction vers l'extérieur
        let distance, nx = 0, ny = 0;
        if (qx > 0 && qy > 0) {
          const d = Math.hypot(qx, qy);
          distance = r - d;
          nx = qx / d;
          ny = qy / d;
        } else if (qx > qy) {
          distance = r - qx;
          nx = 1;
        } else {
          distance = r - qy;
          ny = 1;
        }

        const t = Math.min(Math.max(distance / biseau, 0), 1) * PAS;
        const k = Math.floor(t);
        const force = courbe ? courbe(t / PAS) : (profil[k] + ((profil[k + 1] ?? 0) - profil[k]) * (t - k)) / profilMax;

        // Le verre convexe ramène vers le bord ce qui se trouve plus au centre
        image.data[i] = 127.5 - Math.sign(px) * nx * force * 127.5;
        image.data[i + 1] = 127.5 - Math.sign(py) * ny * force * 127.5;
        image.data[i + 2] = 128;
        image.data[i + 3] = 255;
      }
    }
    ctx.putImageData(image, 0, 0);
    return canvas;
  }

  /* ---------- Filtres SVG, partagés entre les éléments de même taille ---------- */

  const filtres = new Map();
  let conteneur = null;

  const noeud = (nom, attributs, parent) => {
    const el = document.createElementNS(SVG, nom);
    for (const [cle, valeur] of Object.entries(attributs)) el.setAttribute(cle, valeur);
    parent.append(el);
    return el;
  };

  function obtenirFiltre(l, h, r) {
    const id = `verre-${l}-${h}-${r}`;
    if (filtres.has(id)) return id;

    if (!conteneur) {
      conteneur = noeud("svg", { width: 0, height: 0, "aria-hidden": "true", style: "position:absolute" }, document.body);
    }
    const filtre = noeud("filter", {
      id, x: 0, y: 0, width: l, height: h,
      filterUnits: "userSpaceOnUse",
      "color-interpolation-filters": "sRGB", // indispensable : sinon la carte est mal lue
    }, conteneur);
    noeud("feImage", { href: dessinerCarte(l, h, r).toDataURL(), x: 0, y: 0, width: l, height: h, preserveAspectRatio: "none", result: "carte" }, filtre);

    // Rouge, vert et bleu sont déviés un peu différemment, puis recombinés
    const echelle = 2 * REGLAGES.epaisseur * profilMax;
    const canaux = [
      ["1 0 0 0 0  0 0 0 0 0  0 0 0 0 0  0 0 0 1 0", 1 - REGLAGES.dispersion],
      ["0 0 0 0 0  0 1 0 0 0  0 0 0 0 0  0 0 0 1 0", 1],
      ["0 0 0 0 0  0 0 0 0 0  0 0 1 0 0  0 0 0 1 0", 1 + REGLAGES.dispersion],
    ];
    canaux.forEach(([matrice, facteur], i) => {
      noeud("feDisplacementMap", { in: "SourceGraphic", in2: "carte", scale: echelle * facteur, xChannelSelector: "R", yChannelSelector: "G" }, filtre);
      noeud("feColorMatrix", { type: "matrix", values: matrice, result: `c${i}` }, filtre);
    });
    noeud("feBlend", { in: "c0", in2: "c1", mode: "screen", result: "c01" }, filtre);
    noeud("feBlend", { in: "c01", in2: "c2", mode: "screen" }, filtre);

    filtres.set(id, filtre);
    return id;
  }

  // Partagé avec verre-reactif.js (lentille des sélecteurs)
  window.verreOptique = { refractionPossible, dessinerCarte, noeud };

  /* ---------- Gestionnaire ---------- */

  class LiquidGlassManager {
    constructor() {
      this.elements = new Set();
      this.tailles = new ResizeObserver((entrees) => entrees.forEach((e) => this.actualiser(e.target)));
      this.dom = new MutationObserver((mutations) => mutations.forEach((m) => this.surMutation(m)));
      document.querySelectorAll(".liquid-glass").forEach((el) => this.applyEffect(el));
      this.dom.observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ["class"] });
    }

    surMutation({ type, target, addedNodes, removedNodes }) {
      if (type === "attributes") {
        const verre = target.classList.contains("liquid-glass");
        if (verre) this.applyEffect(target);
        else if (this.elements.has(target) && !target.classList.contains("liquid-glass-surface")) this.removeEffect(target);
        return;
      }
      for (const n of addedNodes) {
        if (n.nodeType !== Node.ELEMENT_NODE) continue;
        if (n.matches(".liquid-glass")) this.applyEffect(n);
        n.querySelectorAll(".liquid-glass").forEach((el) => this.applyEffect(el));
      }
      if (removedNodes.length) this.elements.forEach((el) => el.isConnected || this.removeEffect(el));
    }

    applyEffect(element) {
      if (this.elements.has(element)) return;
      this.elements.add(element);
      if (!element.classList.contains("liquid-glass")) element.classList.add("liquid-glass-surface");

      const surUnVerre = element.parentElement?.closest(VERRES);
      if (refractionPossible && !surUnVerre && element.dataset.glass !== "leger") {
        this.tailles.observe(element, { box: "border-box" }); // déclenche aussi le premier rendu
      }
    }

    actualiser(element) {
      const l = Math.round(element.offsetWidth);
      const h = Math.round(element.offsetHeight);
      if (!l || !h || !this.elements.has(element)) return;
      const rayon = parseFloat(getComputedStyle(element).borderTopLeftRadius) || 0;
      const r = Math.round(Math.min(rayon, l / 2, h / 2));
      element.style.setProperty("--refraction", `url(#${obtenirFiltre(l, h, r)})`);
    }

    removeEffect(element) {
      if (!this.elements.delete(element)) return;
      this.tailles.unobserve(element);
      element.classList.remove("liquid-glass-surface");
      element.style.removeProperty("--refraction");
    }

    destroy() {
      this.dom.disconnect();
      this.tailles.disconnect();
      this.elements.forEach((el) => this.removeEffect(el));
      conteneur?.remove();
      conteneur = null;
      filtres.clear();
    }
  }

  const demarrer = () => {
    window.liquidGlassManager?.destroy();
    window.liquidGlassManager = new LiquidGlassManager();
  };
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", demarrer);
  else demarrer();
})();
