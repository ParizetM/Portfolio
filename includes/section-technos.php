<?php
// Section Technologies & Outils extraite de home.php
?>
<section id="competences" class="px-4 flex flex-col items-center justify-center py-8 antialiased md:py-16 section">
  <h1 class="text-center mb-8 text-4xl font-extrabold leading-none tracking-tight text-white md:text-5xl xl:text-6xl">
    Ma Toolbox
  </h1>

  <div class="max-w-4xl mx-auto w-full pb-12">
    <!-- Conteneur des bulles technologiques flottantes -->
    <div class="skill-container relative h-[600px] w-full rounded-xl p-4 pr-8 mb-20 overflow-visible border-2 border-dashed border-gray-400/30">
      <?php
      // Inclusion des fonctions pour les technologies
      include_once 'includes/tech-functions.php';

      // Configuration des répertoires d'icônes
      $clickableDir = 'assets/icons/technos';
      $nonClickableDir1 = 'assets/icons/techno-autre/language';
      $nonClickableDir2 = 'assets/icons/techno-autre/outil';

      // Récupération des fichiers d'icônes
      $clickableFiles = getTechFiles($clickableDir);
      $nonClickableFiles1 = getTechFiles($nonClickableDir1);
      $nonClickableFiles2 = getTechFiles($nonClickableDir2);
      $nonClickableFiles = array_merge($nonClickableFiles1, $nonClickableFiles2);

      // Configuration des paramètres d'affichage
      $config = getTechConfig();
      $positions = [];

      // Génération des bulles non-cliquables
      foreach ($nonClickableFiles as $file) {
        $fileName = pathinfo($file, PATHINFO_FILENAME);
        $size = $config['sizes'][array_rand($config['sizes'])];
        $radius = $size / 2;
        $delay = $config['delays'][array_rand($config['delays'])];
        $attempts = 0;

        do {
          $x = rand(5, 85);
          $y = rand(5, 75);
          $overlap = checkOverlap($x, $y, $radius, $positions);
          $attempts++;
        } while ($overlap && $attempts < $config['maxAttempts']);

        // Placer la bulle même en cas de chevauchement après maxAttempts
        $positions[] = ['x' => $x, 'y' => $y, 'radius' => $radius];
        $iconPath = in_array($file, $nonClickableFiles1) ? 'assets/icons/techno-autre/language/' : 'assets/icons/techno-autre/outil/';
        generateTechBubble($file, $fileName, $size, $x, $y, $delay, false, $iconPath);
      }

      // Génération des bulles cliquables
      foreach ($clickableFiles as $file) {
        $fileName = pathinfo($file, PATHINFO_FILENAME);
        $size = $config['sizes'][array_rand($config['sizes'])];
        $radius = $size / 2;
        $delay = $config['delays'][array_rand($config['delays'])];
        $attempts = 0;

        do {
          $x = rand(5, 80);
          $y = rand(5, 75);
          $overlap = checkOverlap($x, $y, $radius, $positions);
          $attempts++;
        } while ($overlap && $attempts < $config['maxAttempts']);

        // Placer la bulle même en cas de chevauchement après maxAttempts
        $positions[] = ['x' => $x, 'y' => $y, 'radius' => $radius];
        generateTechBubble($file, $fileName, $size, $x, $y, $delay, true);
      }
      ?>
    </div>
  </div>

  <!-- Styles CSS pour les bulles interactives -->
  <style>
    /* Wrapper qui contient la bulle et le tooltip */
    .skill-bubble-wrapper {
      position: absolute;
      width: var(--size);
      height: var(--size);
      top: var(--y);
      left: var(--x);
      pointer-events: none;
    }

    .skill-bubble-wrapper .skill-bubble {
      position: relative;
      width: 100%;
      height: 100%;
      top: 0;
      left: 0;
      pointer-events: auto;
    }

    /* Tooltip au hover - maintenant en dehors de la bulle */
    .tech-tooltip {
      position: absolute;
      bottom: -35px;
      left: 50%;
      transform: translateX(-50%);
      background: rgba(234, 88, 12, 0.95);
      color: white;
      padding: 4px 12px;
      border-radius: 6px;
      font-size: 0.875rem;
      white-space: nowrap;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s ease;
      z-index: 1000;
    }

    .tech-tooltip::before {
      content: '';
      position: absolute;
      top: -4px;
      left: 50%;
      transform: translateX(-50%);
      border-left: 5px solid transparent;
      border-right: 5px solid transparent;
      border-bottom: 5px solid rgba(234, 88, 12, 0.95);
    }

    .skill-bubble-wrapper:hover .tech-tooltip {
      opacity: 1;
    }

    /* Agrandissement des icônes */
    .skill-bubble .skill-icon {
      width: 60%;
      height: 60%;
      object-fit: contain;
    }

    .draggable-bubble {
      user-select: none;
      -webkit-user-select: none;
      -webkit-touch-callout: none;
      -webkit-user-drag: none;
      touch-action: pan-y pinch-zoom; /* le reste est géré par bulles.js */
      will-change: transform;
    }

    .draggable-bubble:active {
      cursor: grabbing;
    }

    /* Piloté par bulles.js : position et zoom viennent du script */
    .anime .skill-bubble-wrapper {
      top: 0;
      left: 0;
      transition: none;
      will-change: transform;
    }

    .anime .skill-bubble-wrapper:hover {
      z-index: 10;
    }

    .anime .skill-bubble.skill-bubble {
      animation: none;
      transition: none;
    }

    /* Le verre est dessiné par le canvas : la bulle HTML devient transparente */
    .bulles-verre {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
    }

    .fusion .skill-bubble.skill-bubble {
      background: none;
      border-color: transparent;
      box-shadow: none;
      backdrop-filter: none;
    }

    .fusion .skill-bubble::before,
    .fusion .skill-bubble::after {
      display: none;
    }

    /* Affichage mobile - garder les textes visibles */
    @media (max-width: 768px) {
      .tech-label {
        display: block !important;
        font-size: 0.6rem;
        margin-top: 2px;
      }

      .tech-tooltip {
        display: none;
      }

      .skill-bubble .skill-icon {
        width: 40%;
        height: 40%;
      }
    }
  </style>

  <!-- Mouvement, fusion et glisser-déposer des bulles -->
  <script src="assets/js/bulles.js" defer></script>

  <!-- Tableau détaillé des technologies -->
  <div class="w-auto">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Section Langages de programmation -->
      <div class="glass-card p-6 md:p-8">
        <h3 class="text-xl font-bold text-orange-500 mb-4 flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
          </svg>
          Langages
        </h3>
        <div class="grid grid-cols-2 gap-x-6 gap-y-3">
          <?php
          // Affichage des technologies cliquables
          foreach ($clickableFiles as $file) {
            $fileName = pathinfo($file, PATHINFO_FILENAME);
            $nom_techno = str_replace(' ', '_', $fileName);
            echo "<div class='flex items-center gap-2 mb-2 transition duration-300 hover:transform hover:translate-x-1'>";
            include 'includes/badge-techno.php';
            echo "</div>";
          }

          // Affichage des langages non-cliquables
          foreach ($nonClickableFiles1 as $file) {
            $fileName = pathinfo($file, PATHINFO_FILENAME);
            echo "<div class='flex items-center gap-2 mb-2 transition duration-300 hover:transform hover:translate-x-1'>";
            echo "<img src='assets/icons/techno-autre/language/$file' alt='$fileName' class='w-5 h-5 ml-4'>";
            echo "<span class='text-gray-300'>$fileName</span>";
            echo "</div>";
          }
          ?>
        </div>
      </div>

      <!-- Section Outils -->
      <div class="glass-card p-6 md:p-8">
        <h3 class="text-xl font-bold text-orange-500 mb-4 flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          Outils
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-3">
          <?php
          // Affichage des outils
          foreach ($nonClickableFiles2 as $file) {
            $fileName = pathinfo($file, PATHINFO_FILENAME);
            echo "<div class='flex items-center gap-2 mb-2 transition duration-300 hover:transform hover:translate-x-1'>";
            echo "<img src='assets/icons/techno-autre/outil/$file' alt='$fileName' class='w-5 h-5 ml-4'>";
            echo "<span class='text-gray-300'>$fileName</span>";
            echo "</div>";
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</section>
