/**
 * Navigation sans rechargement : la nav reste en place, seul #contenu est remplacé.
 *
 * - Les pages PHP ne changent pas : on les télécharge et on en extrait #contenu.
 * - D'un filtre de projets à l'autre, seule la grille .project-grid est remplacée.
 * - Page inattendue ou erreur réseau : le lien s'ouvre normalement.
 *
 * Pour les scripts de page, relancés à chaque affichage :
 * - window.vieDePage.signal est annulé quand la page s'en va (à passer à addEventListener) ;
 * - l'événement document "contenu:change" suit chaque changement.
 */
(() => {
  "use strict";
  window.vieDePage = new AbortController();
  if (window.navigationPrete || !window.DOMParser) return;
  window.navigationPrete = true;

  const SORTIE = 90, ENTREE = 220;   // durées du fondu, en ms
  const PATIENCE = 250;              // délai avant de montrer que ça charge
  const ABANDON = 15000;             // au-delà, le navigateur ouvre la page lui-même
  const FRAICHEUR = 15000;           // durée de vie d'une page préchargée
  const calme = matchMedia("(prefers-reduced-motion: reduce)");
  const dossier = (url) => url.pathname.replace(/[^/]*$/, "");
  const racine = dossier(location);

  // Identité d'une page du site, ou null si le lien n'en est pas une
  function cle(url) {
    if (url.origin !== location.origin || dossier(url) !== racine) return null;
    const fichier = url.pathname.slice(racine.length);
    if (fichier !== "" && fichier !== "index.php") return null;
    const p = url.searchParams;
    return [p.get("page") ?? "home", p.get("id") ?? "", p.get("techno") ?? ""].join("|");
  }

  /* ---------- Téléchargement ---------- */
  const pages = new Map();
  function charger(url) {
    const adresse = url.href.split("#")[0];
    const connue = pages.get(adresse);
    if (connue && Date.now() - connue.t < FRAICHEUR) return connue.html;
    const html = fetch(adresse, { signal: AbortSignal.timeout?.(ABANDON) }).then((r) => r.text());
    html.catch(() => pages.delete(adresse));
    pages.set(adresse, { t: Date.now(), html });
    return html;
  }

  function lienInterne(e) {
    const a = e.target.closest?.("a[href]");
    if (!a || a.target || a.hasAttribute("download")) return null;
    const url = new URL(a.href);
    return cle(url) === null ? null : url;
  }

  // Préchargement : au survol prolongé, ou dès que le doigt se pose
  let attente = 0;
  const precharger = (url) => { if (cle(url) !== courante) charger(url).catch(() => {}); };
  document.addEventListener("pointerover", (e) => {
    clearTimeout(attente);
    const url = e.pointerType === "mouse" && lienInterne(e);
    if (url) attente = setTimeout(precharger, 60, url);
  });
  document.addEventListener("pointerdown", (e) => {
    const url = lienInterne(e);
    if (url) precharger(url);
  });

  /* ---------- Remplacement ---------- */
  let courante = cle(new URL(location.href));
  let numero = 0;
  const dejaCharges = new Set();

  const fondu = (el, de, a, duree) =>
    el.animate({ opacity: [de, a] }, { duration: calme.matches ? 0 : duree, easing: "ease-out", fill: "forwards" });

  // Un script inséré depuis une page téléchargée ne s'exécute pas : il faut le recréer
  function relancerScripts(el) {
    for (const ancien of el.querySelectorAll("script")) {
      const externe = ancien.src && !ancien.src.startsWith(location.origin);
      if (externe && dejaCharges.has(ancien.src)) continue;
      if (externe) dejaCharges.add(ancien.src);
      const script = document.createElement("script");
      for (const { name, value } of ancien.attributes) script.setAttribute(name, value);
      script.async = false;
      script.textContent = ancien.textContent;
      ancien.replaceWith(script);
    }
  }

  function copierLienActif(source, selecteur) {
    const neufs = source.querySelectorAll(selecteur);
    document.querySelectorAll(selecteur).forEach((a, i) => {
      const valeur = neufs[i]?.getAttribute("aria-current");
      if (valeur) a.setAttribute("aria-current", valeur);
      else a.removeAttribute("aria-current");
    });
  }

  function defiler(url, y, doux) {
    const ancre = url.hash && document.getElementById(decodeURIComponent(url.hash.slice(1)));
    const behavior = doux && !calme.matches ? "smooth" : "instant";
    if (y !== undefined) scrollTo({ top: y, behavior });
    else if (ancre) ancre.scrollIntoView({ behavior });
    else scrollTo({ top: 0, behavior });
  }

  // Contact est une section de l'accueil : tant qu'on y est, c'est ce lien qui est actif dans la nav
  function marquerContact() {
    const section = document.getElementById("contact");
    if (!section) return;
    const enBas = scrollY > 0 && scrollY + innerHeight >= document.documentElement.scrollHeight - 4;
    const dedans = enBas || section.getBoundingClientRect().top < innerHeight * 0.4;
    const marquer = (href, valeur) => document.querySelectorAll(`.floating-nav a[href="${href}"]`).forEach((a) => {
      if (!valeur) a.removeAttribute("aria-current");
      else if (a.getAttribute("aria-current") !== valeur) a.setAttribute("aria-current", valeur);
    });
    marquer("index.php", dedans ? "" : "page");
    marquer("index.php#contact", dedans ? "location" : "");
  }
  addEventListener("scroll", marquerContact, { passive: true });
  addEventListener("DOMContentLoaded", marquerContact);

  const annoncer = () => {
    marquerContact();
    document.dispatchEvent(new CustomEvent("contenu:change"));
  };

  // Défilement doux terminé : la position n'a pas bougé depuis 150 ms
  function finDefilement(suite) {
    let y = scrollY, stable = performance.now();
    const debut = stable;
    requestAnimationFrame(function verifier(t) {
      if (scrollY !== y) { y = scrollY; stable = t; }
      if (t - stable > 150 || t - debut > 4000) suite();
      else requestAnimationFrame(verifier);
    });
  }

  async function afficher(url, y) {
    const moi = ++numero;
    const voulue = cle(url);
    if (voulue === courante) {
      defiler(url, y, true);
      finDefilement(() => { if (moi === numero) annoncer(); });
      return;
    }

    const html = document.documentElement;
    const lent = setTimeout(() => html.classList.add("chargement"), PATIENCE);
    let page;
    try {
      page = new DOMParser().parseFromString(await charger(url), "text/html");
    } catch { /* traité juste après */ }
    clearTimeout(lent);
    if (moi !== numero) return; // un autre lien a été choisi entre-temps
    html.classList.remove("chargement");
    const nouveau = page?.getElementById("contenu");
    if (!nouveau) { location.href = url.href; return; }

    const contenu = document.getElementById("contenu");
    const filtres = contenu.querySelector("#filters-container");
    const surPlace = filtres && nouveau.querySelector("#filters-container");
    const zone = surPlace ? contenu.querySelector(".project-grid") : contenu;
    const source = surPlace ? nouveau.querySelector(".project-grid") : nouveau;

    const sortie = fondu(zone, 1, 0, SORTIE);
    await sortie.finished.catch(() => {});
    if (moi !== numero) { sortie.cancel(); return; }

    if (!surPlace) {
      window.vieDePage.abort();
      window.vieDePage = new AbortController();
      window.pswp?.destroy?.();
      document.body.style.overflow = "";
    }
    zone.replaceChildren(...source.childNodes);
    courante = voulue;

    copierLienActif(page, ".floating-nav a");
    const navs = page.querySelectorAll(".floating-nav");
    document.querySelectorAll(".floating-nav").forEach((nav, i) =>
      nav.classList.toggle("nav-cv", !!navs[i]?.classList.contains("nav-cv")));

    if (surPlace) {
      copierLienActif(nouveau, "#filters-content a");
      // Trop bas dans l'ancienne liste : on remonte aux filtres, ou au premier projet
      // si le choix vient de la barre flottante
      const flottant = filtres.classList.contains("filtres-ouverts");
      const haut = scrollY + (flottant
        ? filtres.getBoundingClientRect().bottom - filtres.querySelector(".barre-filtres").offsetTop - 36
        : filtres.previousElementSibling.getBoundingClientRect().bottom - 90);
      if (y !== undefined || scrollY > haut) defiler(url, y ?? haut, y === undefined);
    } else {
      document.title = page.title;
      defiler(url, y);
      relancerScripts(contenu);
      if (!document.activeElement?.closest(".floating-nav")) contenu.focus({ preventScroll: true });
    }
    annoncer();
    const entree = fondu(zone, 0, 1, ENTREE);
    sortie.cancel();
    entree.finished.then(() => entree.cancel(), () => {});
  }

  /* ---------- Historique ---------- */
  const positions = new Map();
  let etape = history.state?.etape ?? Date.now();
  history.replaceState({ etape }, "");

  document.addEventListener("click", (e) => {
    if (e.defaultPrevented || e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    const url = lienInterne(e);
    if (!url) return;
    e.preventDefault();
    history.scrollRestoration = "manual";
    positions.set(etape, scrollY);
    if (url.href !== location.href) {
      etape = Date.now();
      history.pushState({ etape }, "", url);
    }
    afficher(url);
  });

  addEventListener("popstate", (e) => {
    positions.set(etape, scrollY);
    etape = e.state?.etape ?? Date.now();
    afficher(new URL(location.href), positions.get(etape));
  });

  // Un rechargement (F5) laisse le navigateur retrouver sa position
  addEventListener("pagehide", () => { history.scrollRestoration = "auto"; });

  addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("#contenu script[src]").forEach((s) => dejaCharges.add(s.src));
  });
})();
