/**
 * Bulles de la toolbox : gouttes de verre qui flottent, s'attirent et fusionnent.
 *
 * - Les liens et icônes restent du HTML (cliquables, accessibles).
 * - Le verre est dessiné derrière, sur un canvas WebGL : la fusion vient d'un minimum lissé
 *   entre les distances aux cercles (métaballes).
 * - Sans WebGL 2, les bulles gardent leur style CSS et bougent quand même.
 */
(() => {
  "use strict";
  const cadre = document.querySelector(".skill-container");
  const enveloppes = cadre ? [...cadre.querySelectorAll(".skill-bubble-wrapper")] : [];
  if (!enveloppes.length) return;

  const signal = window.vieDePage?.signal; // annulé quand on quitte la page
  const calme = matchMedia("(prefers-reduced-motion: reduce)").matches;
  const MARGE = 14;        // distance minimale au cadre
  const ECART_REPOS = 24;  // espace entre deux bulles au repos
  const ECART_FUSION = 3;  // espace près du curseur : assez proche pour fusionner
  const PORTEE = 210;      // zone d'influence du curseur
  const FUSION = 14;       // viscosité : plus c'est grand, plus les gouttes se rejoignent tôt
  const GOUTTE = 17;       // rayon de la goutte qui suit le curseur
  const APPUI = 180;       // au doigt : durée d'appui, en ms, qui attrape une bulle

  const borne = (v, a, b) => Math.min(b, Math.max(a, v));
  let L = 0, H = 0;
  const souris = { x: 0, y: 0, r: 0, dedans: false };
  let tenue = null; // bulle en cours de déplacement

  const bulles = enveloppes.map((el) => ({
    el,
    lien: el.querySelector(".skill-bubble"),
    taille: parseFloat(el.style.getPropertyValue("--size")),
    px: parseFloat(el.style.getPropertyValue("--x")) / 100,
    py: parseFloat(el.style.getPropertyValue("--y")) / 100,
    orange: el.querySelector(".clickable") ? 1 : 0,
    phase: Math.random() * 6.28,
    x: 0, y: 0, vx: 0, vy: 0, ax: 0, ay: 0, r: 0, zoom: 1, excitation: 0, survol: false,
  }));

  /* ---------- Placement ---------- */

  function mesurer() {
    L = cadre.clientWidth;
    H = cadre.clientHeight;
    // Sur petit écran, les bulles rétrécissent pour toutes tenir sans se chevaucher
    const aire = bulles.reduce((t, b) => t + Math.PI * (b.taille / 2 + ECART_REPOS / 2) ** 2, 0);
    const echelle = Math.min(1, Math.sqrt((L * H * 0.62) / aire));
    for (const b of bulles) {
      b.r = (b.taille / 2) * echelle;
      b.x = b.px * L + b.r;
      b.y = b.py * H + b.r;
      b.el.style.setProperty("--size", b.r * 2 + "px");
    }
    for (let i = 0; i < 400; i++) ecarter(1);
    for (const b of bulles) { b.ax = b.x; b.ay = b.y; b.vx = b.vy = 0; }
  }

  // Sépare les bulles trop proches et les garde dans le cadre
  function ecarter(force) {
    for (let i = 0; i < bulles.length; i++) {
      const a = bulles[i];
      for (let j = i + 1; j < bulles.length; j++) {
        const b = bulles[j];
        const dx = b.x - a.x || 0.01, dy = b.y - a.y || 0.01;
        const d = Math.hypot(dx, dy);
        const e = Math.max(a.excitation, b.excitation);
        const trop = a.r * a.zoom + b.r * b.zoom + ECART_REPOS + (ECART_FUSION - ECART_REPOS) * e - d;
        if (trop <= 0) continue;
        const k = (trop / d) * 0.5 * force;
        const pa = a === tenue ? 0 : b === tenue ? 2 : 1;
        const pb = b === tenue ? 0 : a === tenue ? 2 : 1;
        a.x -= dx * k * pa; a.y -= dy * k * pa;
        b.x += dx * k * pb; b.y += dy * k * pb;
      }
    }
    for (const b of bulles) {
      b.x = borne(b.x, b.r + MARGE, L - b.r - MARGE);
      b.y = borne(b.y, b.r + MARGE, H - b.r - MARGE);
    }
  }

  function avancer(dt, t) {
    for (const b of bulles) {
      const dx = souris.x - b.x, dy = souris.y - b.y;
      const d = Math.hypot(dx, dy) || 1;
      const proche = souris.dedans && !calme ? borne(1 - (d - b.r) / (PORTEE - b.r), 0, 1) : 0;
      const cible = b === tenue ? 1 : proche;
      b.excitation += (cible - b.excitation) * Math.min(1, dt * 5);
      b.zoom += ((b.survol || b === tenue ? 1.1 : 1) - b.zoom) * Math.min(1, dt * 10);
      if (b === tenue) continue;

      // Rappel vers le point d'ancrage, qui flotte doucement
      const fx = calme ? 0 : Math.cos(t * 0.5 + b.phase) * 5;
      const fy = calme ? 0 : Math.sin(t * 0.8 + b.phase * 1.7) * 8;
      b.vx += (b.ax + fx - b.x) * 9 * dt;
      b.vy += (b.ay + fy - b.y) * 9 * dt;
      // Attraction du curseur, nulle quand il est déjà sur la bulle
      if (d > b.r) {
        b.vx += (dx / d) * proche * 900 * dt;
        b.vy += (dy / d) * proche * 900 * dt;
      }
      const frein = Math.exp(-4.5 * dt);
      b.vx *= frein; b.vy *= frein;
      b.x += b.vx * dt; b.y += b.vy * dt;
    }
    ecarter(0.35);
    const r = souris.dedans && !calme ? GOUTTE : 0;
    souris.r += (r - souris.r) * Math.min(1, dt * 9);
  }

  function placer() {
    for (const b of bulles) {
      b.el.style.transform = `translate(${(b.x - b.r).toFixed(2)}px, ${(b.y - b.r).toFixed(2)}px)`;
      b.lien.style.transform = `scale(${b.zoom.toFixed(3)})`;
    }
  }

  /* ---------- Verre (WebGL) ---------- */

  const N = bulles.length + 1; // + la goutte du curseur
  const VERTEX = `#version 300 es
in vec2 p; void main() { gl_Position = vec4(p, 0., 1.); }`;
  const FRAGMENT = `#version 300 es
precision highp float;
uniform vec2 taille;
uniform float dpr;
uniform vec4 b[${N}];   // x, y, rayon, orange (0 ou 1)
uniform vec3 souris;    // x, y, présence
out vec4 couleur;

void main() {
  vec2 p = vec2(gl_FragCoord.x, taille.y * dpr - gl_FragCoord.y) / dpr;
  float somme = 0., orange = 0.;
  vec2 pente = vec2(0.);
  for (int i = 0; i < ${N}; i++) {
    if (b[i].z < 1.) continue;
    vec2 v = p - b[i].xy;
    float l = max(length(v), .001);
    float w = exp((b[i].z - l) / ${FUSION.toFixed(1)});
    somme += w;
    orange += w * b[i].w;
    pente += w * v / l;
  }
  somme = max(somme, 1e-30);
  float d = -${FUSION.toFixed(1)} * log(somme);  // distance signée à la goutte fusionnée
  orange /= somme;
  vec2 n = pente / somme;

  float dedans = smoothstep(.6, -.6, d);
  float bord = exp(min(d, 0.) / 5.);    // lueur collée au bord
  float biseau = exp(min(d, 0.) / 14.); // épaisseur du verre

  // Teinte : verre gris, ou dégradé orange vers jaune pour les technos cliquables
  float diag = clamp(.5 + dot(p / taille - .5, vec2(.9)), 0., 1.);
  vec3 chaud = mix(vec3(1., .29, 0.), vec3(1., .72, .13), diag);
  vec3 c = mix(vec3(.30, .30, .30), chaud, orange);
  float a = mix(.34, .20, orange);

  // Bord : la lueur jaune-vert de la nav, et de l'orange sur les cliquables
  vec3 lueur = mix(vec3(1., .99, .29), vec3(1., .45, .05), orange * .75);
  float aLueur = bord * mix(.26, .50, orange) * (.75 + .25 * n.y);

  // Lumière du curseur sur les bords qui lui font face
  vec2 v = souris.xy - p;
  float dist = length(v);
  float face = .35 + .65 * max(dot(n, v / max(dist, .001)), 0.);
  float aLum = souris.z * exp(-dist / 95.) * face * biseau * .85;

  // Reflet doux en haut
  float reflet = biseau * max(-n.y, 0.) * .10;

  vec4 o = vec4(c * a, a);
  o = vec4(lueur * aLueur, aLueur) + o * (1. - aLueur);
  o = vec4(vec3(1., .72, .25) * aLum, aLum) + o * (1. - aLum);
  o = vec4(vec3(reflet), reflet) + o * (1. - reflet);

  float ombre = .30 * exp(-max(d, 0.) / 9.) * (1. - dedans);
  couleur = o * dedans + vec4(0., 0., 0., ombre);
}`;

  function creerVerre() {
    const canvas = document.createElement("canvas");
    const gl = canvas.getContext("webgl2", { premultipliedAlpha: true, antialias: false });
    if (!gl) return null;
    const prog = gl.createProgram();
    for (const [type, source] of [[gl.VERTEX_SHADER, VERTEX], [gl.FRAGMENT_SHADER, FRAGMENT]]) {
      const s = gl.createShader(type);
      gl.shaderSource(s, source);
      gl.compileShader(s);
      gl.attachShader(prog, s);
    }
    gl.linkProgram(prog);
    if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) {
      console.warn("Bulles : shader refusé, affichage CSS.", gl.getProgramInfoLog(prog));
      return null;
    }
    gl.useProgram(prog);
    gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
    const p = gl.getAttribLocation(prog, "p");
    gl.enableVertexAttribArray(p);
    gl.vertexAttribPointer(p, 2, gl.FLOAT, false, 0, 0);
    const u = (nom) => gl.getUniformLocation(prog, nom);
    const uTaille = u("taille"), uDpr = u("dpr"), uB = u("b"), uSouris = u("souris");
    const donnees = new Float32Array(N * 4);

    canvas.className = "bulles-verre";
    canvas.setAttribute("aria-hidden", "true");
    cadre.prepend(canvas);
    cadre.classList.add("fusion");
    canvas.addEventListener("webglcontextlost", () => { cadre.classList.remove("fusion"); canvas.remove(); verre = null; });

    return {
      liberer() { gl.getExtension("WEBGL_lose_context")?.loseContext(); },
      dimensionner() {
        const dpr = Math.min(devicePixelRatio || 1, window.modeLeger?.actif ? 1 : 2);
        canvas.width = Math.round(L * dpr);
        canvas.height = Math.round(H * dpr);
        gl.viewport(0, 0, canvas.width, canvas.height);
        gl.uniform2f(uTaille, L, H);
        gl.uniform1f(uDpr, dpr);
      },
      dessiner() {
        bulles.forEach((b, i) => donnees.set([b.x, b.y, b.r * b.zoom, b.orange], i * 4));
        donnees.set([souris.x, souris.y, souris.r, 1], (N - 1) * 4);
        gl.uniform4fv(uB, donnees);
        gl.uniform3f(uSouris, souris.x, souris.y, souris.r / GOUTTE);
        gl.drawArrays(gl.TRIANGLES, 0, 3);
      },
    };
  }

  /* ---------- Attraction et glisser-déposer ----------
     Au doigt, la page doit pouvoir défiler même en partant d'une bulle : un geste vertical rapide
     défile ; un appui court, ou un geste de côté, attrape la bulle. */

  const position = (e) => {
    const r = cadre.getBoundingClientRect();
    return [e.clientX - r.left - cadre.clientLeft, e.clientY - r.top - cadre.clientTop];
  };
  cadre.addEventListener("pointermove", (e) => {
    if (e.pointerType === "touch" && !tenue) return;
    [souris.x, souris.y] = position(e);
    souris.dedans = true;
  });
  cadre.addEventListener("pointerleave", () => (souris.dedans = false));

  for (const b of bulles) {
    let depart = null, deplacee = false, appui = 0;
    b.lien.addEventListener("pointerenter", () => (b.survol = true));
    b.lien.addEventListener("pointerleave", () => (b.survol = false));
    b.lien.addEventListener("dragstart", (e) => e.preventDefault());
    b.lien.addEventListener("pointerdown", (e) => {
      if (e.button || !e.isPrimary || tenue) return;
      const [x, y] = position(e);
      depart = { id: e.pointerId, x, y, dx: b.x - x, dy: b.y - y, t: e.timeStamp };
      deplacee = false;
      if (e.pointerType === "touch") appui = setTimeout(() => { saisir(); navigator.vibrate?.(8); }, APPUI);
    });
    function saisir() {
      clearTimeout(appui);
      deplacee = true;
      tenue = b;
    }
    // Bulle attrapée : le geste est à nous, la page ne défile pas
    b.lien.addEventListener("touchmove", (e) => {
      if (depart && !deplacee) {
        const [x, y] = position(e.touches[0]);
        const ex = Math.abs(x - depart.x), ey = Math.abs(y - depart.y);
        if (Math.max(ex, ey) < 6) return;
        if (ex > ey) saisir();
        else { clearTimeout(appui); depart = null; } // la page défile
      }
      if (tenue === b && e.cancelable) e.preventDefault();
    }, { passive: false });
    // Pas de menu du lien pendant un appui long au doigt
    b.lien.addEventListener("contextmenu", (e) => { if (tenue === b) e.preventDefault(); });
    addEventListener("pointermove", (e) => {
      if (!depart || e.pointerId !== depart.id) return;
      const [x, y] = position(e);
      if (!deplacee) {
        if (e.pointerType === "touch" || Math.hypot(x - depart.x, y - depart.y) < 5) return;
        saisir();
      }
      const nx = borne(x + depart.dx, b.r + MARGE, L - b.r - MARGE);
      const ny = borne(y + depart.dy, b.r + MARGE, H - b.r - MARGE);
      const dt = Math.max(e.timeStamp - depart.t, 8) / 1000;
      b.vx = (nx - b.x) / dt; b.vy = (ny - b.y) / dt; // élan conservé au lâcher
      b.x = nx; b.y = ny;
      depart.t = e.timeStamp;
    }, { signal });
    const lacher = (e) => {
      if (!depart || e.pointerId !== depart.id) return;
      clearTimeout(appui);
      if (tenue === b) {
        tenue = null;
        if (e.pointerType === "touch") souris.dedans = b.survol = false;
        setTimeout(() => (deplacee = false), 50); // après l'éventuel clic de fin de geste
        b.vx = borne(b.vx, -900, 900); b.vy = borne(b.vy, -900, 900);
        b.ax = borne(b.x + b.vx * 0.12, b.r + MARGE, L - b.r - MARGE);
        b.ay = borne(b.y + b.vy * 0.12, b.r + MARGE, H - b.r - MARGE);
      }
      depart = null;
    };
    addEventListener("pointerup", lacher, { signal });
    addEventListener("pointercancel", lacher, { signal });
    b.lien.addEventListener("click", (e) => { if (deplacee) { e.preventDefault(); deplacee = false; } });
  }

  /* ---------- Boucle, active seulement quand la section est visible ---------- */

  let verre = creerVerre();
  cadre.classList.add("anime");
  let visible = false, tourne = false, dernier = 0;

  function boucle(t) {
    if (!visible) { tourne = false; return; }
    window.modeLeger?.image(t - dernier);
    const dt = Math.min((t - dernier) / 1000, 0.033);
    dernier = t;
    avancer(dt, t / 1000);
    placer();
    verre?.dessiner();
    requestAnimationFrame(boucle);
  }
  const taille = new ResizeObserver(() => {
    if (cadre.clientWidth === L && cadre.clientHeight === H) return;
    mesurer();
    verre?.dimensionner();
    placer();
    verre?.dessiner();
  });
  taille.observe(cadre);
  const vue = new IntersectionObserver(([e]) => {
    visible = e.isIntersecting;
    if (visible && !tourne) { tourne = true; dernier = performance.now(); requestAnimationFrame(boucle); }
  });
  vue.observe(cadre);
  signal?.addEventListener("abort", () => {
    visible = false;
    taille.disconnect();
    vue.disconnect();
    verre?.liberer();
  });
})();
