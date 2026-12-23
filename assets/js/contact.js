/**
 * Formulaire de contact : vérification au fil de la saisie, envoi sans recharger la page.
 * Sans JavaScript, le formulaire s'envoie normalement (send_contact.php redirige vers l'accueil).
 */
(() => {
  "use strict";
  const form = document.getElementById("form-contact");
  if (!form) return;
  const carte = form.closest(".contact");
  const merci = carte.querySelector(".contact-merci");
  const echec = form.querySelector(".contact-echec");
  const bouton = form.querySelector(".contact-envoyer");
  const texte = form.querySelector(".contact-texte");
  const message = form.elements.message;
  const libre = form.elements.sujet_libre;
  const tous = [form.elements.name, form.elements.email, message, libre];
  // Le sujet libre ne compte que si « Autre » est choisi
  const champs = () => (form.elements.sujet.value === "Autre" ? [libre, ...tous.slice(0, 3)] : tous.slice(0, 3));
  const BROUILLON = "contact-brouillon";
  form.noValidate = true; // nos messages remplacent les bulles du navigateur

  const erreurDe = (el) => {
    if (!el.value.trim()) return { name: "Il me faut votre nom.", email: "Il me faut votre e-mail pour vous répondre.", message: "Votre message est vide.", sujet_libre: "Précisez votre sujet." }[el.name];
    return el.validity.valid ? "" : "Cette adresse e-mail ne semble pas valide.";
  };
  function montrer(el, erreur) {
    const champ = el.closest(".champ");
    champ.classList.toggle("champ-faux", !!erreur);
    champ.classList.toggle("champ-bon", !erreur && !!el.value.trim());
    el.setAttribute("aria-invalid", String(!!erreur));
    champ.querySelector(".champ-erreur").textContent = erreur;
  }

  // Une erreur n'apparaît qu'en quittant le champ, mais disparaît dès qu'elle est corrigée
  tous.forEach((el) => {
    el.addEventListener("blur", () => { if (el.value.trim()) montrer(el, erreurDe(el)); });
    el.addEventListener("input", () => {
      const faux = el.closest(".champ").classList.contains("champ-faux");
      const erreur = erreurDe(el);
      if (faux || !erreur) montrer(el, erreur);
      else el.closest(".champ").classList.remove("champ-bon");
      garder();
    });
  });

  const ajuster = () => {
    message.style.height = "auto";
    message.style.height = Math.min(message.scrollHeight, 420) + "px";
  };
  message.addEventListener("input", ajuster);

  const suivreMotif = () => { message.placeholder = form.querySelector("[name=sujet]:checked").dataset.idee; };
  form.addEventListener("change", (e) => { 
    if (e.target.name !== "sujet") return;
    suivreMotif();
    garder();
  });

  // Brouillon : changer de page ne fait pas perdre le message
  function garder() {
    try {
      sessionStorage.setItem(BROUILLON, JSON.stringify([form.elements.sujet.value, ...tous.map((el) => el.value)]));
    } catch { /* stockage indisponible : tant pis */ }
  }
  const oublier = () => { try { sessionStorage.removeItem(BROUILLON); } catch { /* idem */ } };
  try {
    const [sujet, ...valeurs] = JSON.parse(sessionStorage.getItem(BROUILLON)) ?? [];
    if (sujet) form.elements.sujet.value = sujet;
    tous.forEach((el, i) => { if (!el.value) el.value = valeurs[i] ?? ""; });
  } catch { /* brouillon illisible */ }
  suivreMotif();
  if (message.value) ajuster();

  let enCours = false;
  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    if (enCours) return;
    echec.textContent = "";
    champs().forEach((el) => montrer(el, erreurDe(el)));
    const premier = champs().find((el) => erreurDe(el));
    if (premier) { premier.focus(); return; }

    enCours = true;
    bouton.classList.add("envoi");
    bouton.setAttribute("aria-disabled", "true");
    texte.textContent = "Envoi…";
    try {
      const reponse = await fetch(form.action, {
        method: "POST",
        body: new FormData(form),
        headers: { Accept: "application/json" },
        signal: AbortSignal.timeout?.(40000),
      });
      const { ok, erreurs } = await reponse.json();
      if (ok) reussir();
      else {
        champs().forEach((el) => { if (erreurs[el.name]) montrer(el, erreurs[el.name]); });
        echec.textContent = erreurs.envoi ?? "";
      }
    } catch {
      echec.textContent = "Pas de réponse du serveur. Votre message est toujours là : vérifiez votre connexion et réessayez.";
    }
    enCours = false;
    bouton.classList.remove("envoi");
    bouton.removeAttribute("aria-disabled");
    texte.textContent = "Envoyer";
  });

  function retourner(envoye) {
    carte.classList.toggle("contact-envoye", envoye);
    form.inert = envoye;
    merci.inert = !envoye;
  }
  function reussir() {
    const prenom = form.elements.name.value.trim().split(/\s+/)[0];
    merci.querySelector(".contact-merci-titre").textContent = `Merci ${prenom} !`;
    oublier();
    message.value = "";
    message.style.height = "";
    message.closest(".champ").classList.remove("champ-bon");
    retourner(true);
    merci.focus({ preventScroll: true });
  }
  carte.querySelector(".contact-encore").addEventListener("click", () => {
    retourner(false);
    message.focus({ preventScroll: true });
  });
})();
