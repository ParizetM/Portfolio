/**
 * Réactions du verre à la souris.
 *
 * 1. Lumière : les bords de verre s'éclairent à l'approche du curseur, même depuis l'extérieur
 *    (variables --lx / --ly, lues par styles.css).
 * 2. Lentille : dans un conteneur [data-goutte], une pastille de verre va d'un élément
 *    .liquid-btn à l'autre. Elle se soulève, réfracte les textes qu'elle survole, puis se pose.
 *    Elle se repose sur l'élément [aria-current] ou le bouton radio coché, s'il existe.
 *    Avec data-glisser, on peut l'attraper (souris ou doigt) et la lâcher sur un lien pour l'ouvrir.
 *    La nav n'est jamais rechargée (voir navigation.js) : le mouvement continue d'une page à l'autre.
 *    Réfraction sur Chromium seulement ; ailleurs, même mouvement sans déformation.
 */
(() => {
  "use strict";
  const calme = matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ---------- Lumière ---------- */
  const visibles = new Set();
  const vue = new IntersectionObserver((entrees) =>
    entrees.forEach((e) => (e.isIntersecting ? visibles.add(e.target) : visibles.delete(e.target))));
  const observer = () => document.querySelectorAll(".floating-nav, .glass-card, .btn-verre").forEach((el) => vue.observe(el));
  observer();

  let x = 0, y = 0, prevu = false;
  function eclairer() {
    prevu = false;
    const rects = [...visibles].map((el) => [el, el.getBoundingClientRect()]);
    for (const [el, r] of rects) {
      el.style.setProperty("--lx", `${(x - r.left).toFixed(0)}px`);
      el.style.setProperty("--ly", `${(y - r.top).toFixed(0)}px`);
    }
  }
  const demander = () => { if (!prevu) { prevu = true; requestAnimationFrame(eclairer); } };
  addEventListener("pointermove", (e) => {
    if (e.pointerType === "touch") return;
    x = e.clientX; y = e.clientY;
    demander();
  }, { passive: true });
  addEventListener("scroll", () => { if (x || y) demander(); }, { passive: true });

  /* ---------- Lentille ---------- */

  const BISEAU = 18;       // largeur du bord qui dévie la lumière, en px
  const DEVIATION = 5;     // décalage au bord, en px ; au-delà de BISEAU / 2, l'image se replie
  const FOND = "#303030";  // couleur du verre sous la lentille
  const RAIDEUR = 300;     // vitesse du déplacement
  const AMORTI = 0.86;     // 1 = arrêt net, moins = léger dépassement
  const optique = window.verreOptique;
  let compteur = 0;

  // Filtre dont la largeur change à chaque image sans rien recalculer :
  // deux extrémités arrondies fixes et un milieu étirable
  function creerFiltre(h) {
    if (!optique?.refractionPossible) return null;
    const { noeud, dessinerCarte } = optique;
    const r = Math.floor(h / 2);
    const carte = dessinerCarte(2 * r + 2, h, r, BISEAU, (t) => (1 - t) ** 2);
    const decouper = (x, l) => {
      const c = document.createElement("canvas");
      c.width = l;
      c.height = h;
      c.getContext("2d").drawImage(carte, x, 0, l, h, 0, 0, l, h);
      return c.toDataURL();
    };
    const id = `lentille-${++compteur}`;
    const svg = noeud("svg", { width: 0, height: 0, "aria-hidden": "true", style: "position:absolute" }, document.body);
    const filtre = noeud("filter", { id, x: 0, y: 0, height: h, filterUnits: "userSpaceOnUse", "color-interpolation-filters": "sRGB" }, svg);
    const image = (x, l, nom) => noeud("feImage", { href: decouper(x, l), x: 0, y: 0, width: l, height: h, preserveAspectRatio: "none", result: nom }, filtre);
    const milieu = image(r, 1, "milieu");
    image(0, r, "gauche");
    const droite = image(r + 2, r, "droite");
    const fusion = noeud("feMerge", { result: "carte" }, filtre);
    for (const nom of ["milieu", "gauche", "droite"]) noeud("feMergeNode", { in: nom }, fusion);
    const deviation = noeud("feDisplacementMap", { in: "SourceGraphic", in2: "carte", scale: 0, xChannelSelector: "R", yChannelSelector: "G", result: "devie" }, filtre);
    // Le parent est déjà en verre : la lentille n'en voit que les textes, sur fond transparent.
    // Sans ce fond, le texte d'origine resterait visible sous le texte dévié.
    const fond = noeud("feFlood", { "flood-color": FOND, "flood-opacity": 0, result: "fond" }, filtre);
    const pile = noeud("feMerge", {}, filtre);
    for (const nom of ["fond", "devie"]) noeud("feMergeNode", { in: nom }, pile);
    return {
      url: `url(#${id})`,
      regler(l, force) {
        filtre.setAttribute("width", l);
        milieu.setAttribute("width", l);
        droite.setAttribute("x", l - r);
        fond.setAttribute("flood-opacity", Math.min(force * 3, 1).toFixed(3));
        deviation.setAttribute("scale", (2 * DEVIATION * force).toFixed(2));
      },
      retirer: () => svg.remove(),
    };
  }

  const zones = new Map(); // conteneur → fonction de nettoyage

  function preparer(zone) {
    const vie = new AbortController();
    const { signal } = vie;
    const goutte = document.createElement("span");
    goutte.className = "goutte";
    goutte.setAttribute("aria-hidden", "true");
    zone.append(goutte);

    // Centre et taille, chacun sur un ressort : v = valeur, d = dérivée
    const etat = { x: { v: 0, d: 0 }, y: { v: 0, d: 0 }, l: { v: 0, d: 0 }, h: { v: 0, d: 0 } };
    let elevation = 0;   // 0 = posée, 1 = soulevée (la réfraction suit)
    let cible = null, posee = false, tourne = false, dernier = 0;
    let filtre = null, hauteurFiltre = 0;
    let prise = null;    // déplacement à la main : { x0, y0, x, y, active }
    let ouverture = 0;   // lien choisi, page en train de changer (minuterie de secours)

    const mesurer = (el) => {
      const z = zone.getBoundingClientRect(), r = el.getBoundingClientRect();
      return { x: r.left - z.left + r.width / 2, y: r.top - z.top + r.height / 2, l: r.width, h: r.height };
    };

    function dessiner() {
      const l = Math.round(etat.l.v), h = Math.round(etat.h.v);
      goutte.style.width = l + "px";
      goutte.style.height = h + "px";
      goutte.style.transform =
        `translate(${(etat.x.v - l / 2).toFixed(2)}px, ${(etat.y.v - h / 2).toFixed(2)}px) scale(${(1 + 0.08 * elevation).toFixed(4)})`;
      goutte.style.setProperty("--elevation", elevation.toFixed(3));

      if (!window.modeLeger?.actif && elevation > 0.01 && l > 3 && h > 3) {
        if (h !== hauteurFiltre) {
          filtre?.retirer();
          filtre = creerFiltre(h);
          hauteurFiltre = h;
        }
        filtre?.regler(l, elevation);
        goutte.style.backdropFilter = filtre?.url ?? "";
      } else {
        goutte.style.backdropFilter = "";
      }
    }

    function animer(t) {
      if (!cible || !zone.isConnected) { tourne = false; return; }
      window.modeLeger?.image(t - dernier);
      let temps = Math.min((t - dernier) / 1000, 0.05);
      dernier = t;
      const but = prise?.active ? suivre() : mesurer(cible);
      while (temps > 0) {
        const dt = Math.min(temps, 0.008);
        temps -= dt;
        for (const k in etat) {
          // Tenue à la main, la pastille colle au doigt
          const raideur = prise?.active && (k === "x" || k === "y") ? RAIDEUR * 6 : RAIDEUR;
          const c = 2 * AMORTI * Math.sqrt(raideur);
          etat[k].d += ((but[k] - etat[k].v) * raideur - etat[k].d * c) * dt;
          etat[k].v += etat[k].d * dt;
        }
        const reste = Math.hypot(but.x - etat.x.v, but.y - etat.y.v);
        const haut = prise?.active ? 1 : Math.min(reste / 24, 1);
        elevation += (haut - elevation) * Math.min(1, dt * (haut > elevation ? 22 : 11));
      }
      const bouge = prise?.active || elevation > 0.01 || Object.keys(etat).some((k) => Math.abs(but[k] - etat[k].v) > 0.15 || Math.abs(etat[k].d) > 2);
      if (!bouge) poser(but);
      dessiner();
      if (bouge) requestAnimationFrame(animer);
      else tourne = false;
    }
    function poser(but) {
      for (const k in etat) { etat[k].v = but[k]; etat[k].d = 0; }
      elevation = 0;
    }

    function aller(el) {
      cible = el;
      zone.classList.toggle("goutte-visible", !!el);
      if (!el) { posee = false; return; }
      if (!posee || calme) {
        posee = true;
        poser(mesurer(el));
        dessiner();
        return;
      }
      demarrer();
    }
    function demarrer() {
      if (tourne) return;
      tourne = true;
      dernier = performance.now();
      requestAnimationFrame(animer);
    }
    // data-repos="mobile" : lien actif seulement quand la nav de droite est masquée
    const petit = matchMedia("(max-width: 768px)");
    const actif = () => [...zone.querySelectorAll("[aria-current], .liquid-btn:has(:checked)")]
      .find((el) => el.offsetWidth && (el.dataset.repos !== "mobile" || petit.matches));
    const occupee = () => prise?.active || ouverture;
    const repos = () => { if (!occupee()) aller(actif() ?? null); };
    petit.addEventListener("change", repos, { signal });
    zone.querySelectorAll(".liquid-btn").forEach((el) => {
      el.addEventListener("pointerenter", () => { if (!occupee()) aller(el); });
      el.addEventListener("focus", () => { if (!occupee()) aller(el); });
      el.addEventListener("blur", repos);
    });
    zone.addEventListener("pointerleave", repos);
    zone.addEventListener("change", repos); // boutons radio
    // Les boutons changent de taille quand la police arrive : la goutte se recale
    const tailles = new ResizeObserver(() => {
      if (tourne) return; // en mouvement, la cible est déjà remesurée à chaque image
      posee = false;
      aller(cible);
    });
    zone.querySelectorAll(".liquid-btn").forEach((el) => tailles.observe(el));
    tailles.observe(zone);
    zones.set(zone, () => { vie.abort(); tailles.disconnect(); filtre?.retirer(); });
    // Nouvelle page affichée : la pastille rejoint le lien actif
    document.addEventListener("contenu:change", () => {
      clearTimeout(ouverture);
      ouverture = 0;
      repos();
    }, { signal });
    // Le lien actif change au défilement (section Contact) : la pastille suit, sauf si la souris est dessus
    const suivi = new MutationObserver(() => {
      if (!(matchMedia("(hover: hover)").matches && zone.matches(":hover"))) repos();
    });
    suivi.observe(zone, { subtree: true, attributeFilter: ["aria-current"] });
    signal.addEventListener("abort", () => suivi.disconnect());
    repos();

    /* ---------- Attraper la pastille ---------- */
    if (!("glisser" in zone.dataset)) return;
    const liens = () => [...zone.querySelectorAll("a.liquid-btn, label.liquid-btn")].filter((el) => el.offsetWidth);

    // Position voulue sous le doigt, bornée aux liens ; la taille est celle du plus proche
    function suivre() {
      const places = liens().map((el) => ({ el, ...mesurer(el) }));
      const z = zone.getBoundingClientRect();
      const borner = (v, k) => {
        const valeurs = places.map((p) => p[k]);
        return Math.min(Math.max(v, Math.min(...valeurs)), Math.max(...valeurs));
      };
      const x = borner(prise.x - z.left, "x");
      const y = borner(prise.y - z.top, "y");
      const ecart = (p) => Math.hypot(
        Math.max(Math.abs(p.x - x) - p.l / 2, 0),
        Math.max(Math.abs(p.y - y) - p.h / 2, 0));
      const proche = places.reduce((a, b) => (ecart(b) < ecart(a) ? b : a));
      cible = proche.el;
      return { ...mesurer(cible), x, y };
    }

    // Le lien choisi garde la pastille jusqu'au changement de page
    function partir(lien) {
      clearTimeout(ouverture);
      ouverture = setTimeout(() => { ouverture = 0; repos(); }, 20000);
      aller(lien);
    }
    zone.addEventListener("click", (e) => {
      const lien = e.target.closest("a.liquid-btn");
      if (!lien || e.defaultPrevented || e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      partir(lien);
    });
    zone.addEventListener("dragstart", (e) => e.preventDefault());
    zone.addEventListener("pointerdown", (e) => {
      if (!e.isPrimary || e.button !== 0 || ouverture || liens().length < 2) return;
      if (zone.dataset.glisser === "pastille" && e.pointerType === "touch" && !actif()?.contains(e.target)) return;
      prise = { id: e.pointerId, x0: e.clientX, y0: e.clientY, x: e.clientX, y: e.clientY, active: false };
    });
    addEventListener("pointermove", (e) => {
      if (!prise || e.pointerId !== prise.id) return;
      prise.x = e.clientX;
      prise.y = e.clientY;
      // En dessous de 6 px, c'est un clic normal
      if (prise.active || Math.hypot(prise.x - prise.x0, prise.y - prise.y0) < 6) return;
      prise.active = true;
      zone.classList.add("glisse", "goutte-visible");
      const but = suivre();
      if (!posee) { posee = true; poser(but); }
      demarrer();
    }, { signal });

    function lacher(e, annule) {
      if (!prise || e.pointerId !== prise.id) return;
      const { active } = prise;
      if (active) suivre();
      const z = zone.getBoundingClientRect();
      const loin = e.clientY < z.top - 60 || e.clientY > z.bottom + 60;
      prise = null;
      if (!active) return;
      zone.classList.remove("glisse");

      // Le navigateur peut envoyer un clic à la fin du geste : il ne compte pas
      const bloquer = (clic) => { if (clic.isTrusted) { clic.preventDefault(); clic.stopPropagation(); } };
      addEventListener("click", bloquer, true);
      setTimeout(() => removeEventListener("click", bloquer, true), 50);

      const lien = cible;
      if (annule || loin || lien === actif()) { repos(); return; }
      lien.click();
    }
    addEventListener("pointerup", (e) => lacher(e, false), { signal });
    addEventListener("pointercancel", (e) => lacher(e, true), { signal });
    // Retour arrière : la page revient telle quelle, la pastille se remet en place
    addEventListener("pageshow", (e) => {
      if (!e.persisted) return;
      clearTimeout(ouverture);
      ouverture = 0;
      prise = null;
      repos();
    }, { signal });
  }

  function actualiser() {
    zones.forEach((nettoyer, zone) => {
      if (zone.isConnected) return;
      nettoyer();
      zones.delete(zone);
    });
    document.querySelectorAll("[data-goutte]").forEach((zone) => zones.has(zone) || preparer(zone));
    observer();
  }
  actualiser();
  document.addEventListener("contenu:change", actualiser);
})();
