

<?php
// Attend $page. Lien actif : la pastille de verre de la nav s'y repose
$actif = fn(...$pages) => in_array($page, $pages, true) ? 'aria-current="page"' : '';
?>
<!-- Navigation flottante gauche avec effet liquid glass -->
<div class="floating-nav nav-left liquid-glass rounded-full<?= $page === 'cv' ? ' cv-margin-top' : '' ?>">
    <div class="nav-content" data-goutte data-glisser>
        <button onclick="window.history.back()" class="hidden-mobile liquid-btn">
            <img src="assets/icons/arrow_back.svg" alt="Retour" class="w-5 h-5 " />
        </button>
        <a href="index.php" class=" liquid-btn flex items-center gap-2" data-repos="mobile" <?= $actif('home') ?>>
            <img src="assets/icons/Avatar-rounded.svg" alt="Avatar" class="w-5 h-5 md:w-8 md:h-8 " />
            <span class="font-bold text-lg whitespace-nowrap ">Martin Parizet</span>
        </a>
        <a href="index.php?page=projets" class="glass-btn liquid-btn inline-block sm:hidden" <?= $actif('projets', 'projet') ?>>Projets</a>
        <a href="index.php#contact" class="glass-btn liquid-btn inline-block sm:hidden">Contact</a>
        <a href="index.php?page=cv" class="glass-btn liquid-btn inline-block sm:hidden" <?= $actif('cv') ?>>CV</a>
    </div>
</div>

<!-- Navigation flottante droite avec effet liquid glass -->
<div class="floating-nav nav-right liquid-glass rounded-full hidden-mobile<?= $page === 'cv' ? ' cv-margin-top' : '' ?>">
    <div class="nav-content" data-goutte data-glisser>
        <a href="index.php" class="glass-btn hidden-mobile liquid-btn" <?= $actif('home') ?>>Accueil</a>
        <a href="index.php?page=projets" class="glass-btn liquid-btn" <?= $actif('projets', 'projet') ?>>Projets</a>
        <a href="index.php#contact" class="glass-btn liquid-btn">Contact</a>
        <a href="index.php?page=cv" class="glass-btn liquid-btn" <?= $actif('cv') ?>>CV</a>
    </div>
</div>

<!-- Script pour l'effet de suivi de souris plus fluide -->
<script>
const navStates = new WeakMap();

// Fonction pour appliquer les événements followMouse à tous les éléments liquid-glass
function setupLiquidGlassEvents() {
    const liquidElements = document.querySelectorAll('.liquid-glass');
    
    liquidElements.forEach(element => {
        // Éviter de dupliquer les événements
        if (element.hasAttribute('data-liquid-events')) return;
        element.setAttribute('data-liquid-events', 'true');
        
        element.addEventListener('mousemove', function(event) {
            followMouse(this, event);
        });
        
        element.addEventListener('mouseleave', function() {
            resetPosition(this);
        });
    });
}

// Initialiser les effets après le chargement du DOM
document.addEventListener('DOMContentLoaded', function() {
    setupLiquidGlassEvents();
    
    // Observer les changements dans le DOM pour les nouveaux éléments liquid-glass
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                const target = mutation.target;
                if (target.classList.contains('liquid-glass') && !target.hasAttribute('data-liquid-events')) {
                    setupLiquidGlassEvents();
                }
            }
            
            if (mutation.type === 'childList') {
                mutation.addedNodes.forEach(function(node) {
                    if (node.nodeType === Node.ELEMENT_NODE) {
                        if (node.classList && node.classList.contains('liquid-glass')) {
                            setupLiquidGlassEvents();
                        }
                        
                        const childElements = node.querySelectorAll && node.querySelectorAll('.liquid-glass');
                        if (childElements && childElements.length > 0) {
                            setupLiquidGlassEvents();
                        }
                    }
                });
            }
        });
    });
    
    observer.observe(document.body, {
        childList: true,
        subtree: true,
        attributes: true,
        attributeFilter: ['class']
    });
});

/**
 * Gère l'animation de suivi de la souris pour un élément donné.
 *
 * Utilise une interpolation linéaire (lerp) pour déplacer en douceur l'élément
 * vers la position de la souris, avec un effet de retour à la position initiale
 * lorsque la souris quitte l'élément.
 *
 * Fonctions :
 * - followMouse(element, event) : Met à jour la cible de déplacement de l'élément selon la position de la souris.
 * - resetPosition(element) : Ramène l'élément à sa position d'origine.
 * - animateNav(element, state) : Anime le déplacement de l'élément vers la cible définie.
 *
 * @param {HTMLElement} element L'élément à animer.
 * @param {MouseEvent} event L'événement souris utilisé pour déterminer la position cible.
 *
 * Variables :
 * - navStates : Map stockant l'état d'animation de chaque élément (position actuelle, cible, etc.).
 */
function followMouse(element, event) {
    // Au tactile, un appui simule un mouvement de souris : pas de suivi
    if (!window.matchMedia('(hover: hover)').matches) return;
    if (!navStates.has(element)) {
        navStates.set(element, { targetX: 0, targetY: 0, currentX: 0, currentY: 0, animating: false });
    }
    const state = navStates.get(element);
    const rect = element.getBoundingClientRect();
    const centerX = rect.left + rect.width / 2;
    const centerY = rect.top + rect.height / 2;
    
    // Position de la souris pour l'animation de déplacement
    state.targetX = (event.clientX - centerX) * 0.15;
    state.targetY = (event.clientY - centerY) * 0.15;
    
    // Position de la souris pour l'effet de fondu (en pourcentage)
    const mouseX = ((event.clientX - rect.left) / rect.width) * 100;
    const mouseY = ((event.clientY - rect.top) / rect.height) * 100;
    
    // Mettre à jour les variables CSS pour le gradient
    element.style.setProperty('--mouse-x', mouseX + '%');
    element.style.setProperty('--mouse-y', mouseY + '%');
    
    if (!state.animating) {
        state.animating = true;
        animateNav(element, state);
    }
}

function resetPosition(element) {
    if (!navStates.has(element)) return;
    const state = navStates.get(element);
    state.targetX = 0;
    state.targetY = 0;
    if (!state.animating) {
        state.animating = true;
        animateNav(element, state);
    }
}

function animateNav(element, state) {
    // Propriété translate, et non transform : sur mobile, transform sert à centrer la nav
    // Limiter le déplacement maximal à 5% de la taille de l'élément
    const rect = element.getBoundingClientRect();
    const maxOffsetX = rect.width * 0.017;
    const maxOffsetY = rect.height * 0.025;

    // Clamp la cible dans les limites
    state.targetX = Math.max(-maxOffsetX, Math.min(state.targetX, maxOffsetX));
    state.targetY = Math.max(-maxOffsetY, Math.min(state.targetY, maxOffsetY));

    // Lerp standard
    const lerpFactor = 0.08;
    state.currentX += (state.targetX - state.currentX) * lerpFactor;
    state.currentY += (state.targetY - state.currentY) * lerpFactor;

    element.style.translate = `${state.currentX}px ${state.currentY}px`;

    if (Math.abs(state.currentX - state.targetX) > 0.5 || Math.abs(state.currentY - state.targetY) > 0.5) {
        requestAnimationFrame(() => animateNav(element, state));
    } else {
        state.currentX = state.targetX;
        state.currentY = state.targetY;
        element.style.translate = `${state.currentX}px ${state.currentY}px`;
        state.animating = false;
    }
}

</script>

<!-- Navigation sans rechargement : à charger avant les scripts des pages -->
<script src="assets/js/mode-leger.js"></script>
<script src="assets/js/navigation.js"></script>
<!-- Script Liquid Glass Component -->
<script src="assets/js/liquid-glass.js"></script>
<script src="assets/js/verre-reactif.js" defer></script>
