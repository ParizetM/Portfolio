<!-- Cercles décoratifs d'arrière-plan -->
<div class="circle top-20 left-10 bg-orange-600/20"></div>
<div class="circle top-160 right-0 bg-yellow-400/20"></div>
<div class="circle top-160 right-0 bg-yellow-400/20"></div>
<div class="circle top-340 right-120 bg-yellow-400/20"></div>
<div class="circle top-510 right-50 bg-orange-600/20"></div>
<div class="circle top-640 right-160 bg-yellow-400/20"></div>
<div class="circle top-780 right-100 bg-orange-600/20"></div>
<div class="circle top-880 right-160 bg-orange-600/20"></div>
<div class="circle top-1085 right-270 bg-orange-600/20"></div>
<div class="circle top-1020 right-50 bg-orange-600/20"></div>
<script src="assets/js/scripts.js"></script>




<!-- Carré effet glass simple -->

<!-- Layout principal avec grille responsive -->
<div class="grid grid-cols-1 md:grid-cols-[minmax(0,1fr)_11.5rem] xl:grid-cols-[minmax(0,1fr)_14.5rem]">
  <!-- Contenu principal -->
  <div class="min-w-0 text-gray-300">



    <!-- ========================================
         SECTION À PROPOS
    ======================================== -->
    <section id="about" class="flex flex-col items-center justify-center py-8 antialiased md:py-16 section mt-16">
      <div class="text-center pl-0 md:pl-24">
        <h1 class="mb-4 text-4xl font-extrabold leading-none tracking-tight text-white md:text-5xl xl:text-6xl">
          Martin Parizet
        </h1>
        <?php
        $birth = new DateTime('2005-08-26');
        $now = new DateTime();
        $age = $now->diff($birth)->y;
        ?>
        <p class="max-w-2xl mx-auto text-gray-400 md:mb-12 md:text-lg mb-3 lg:mb-5 lg:text-xl ">
            PORTFOLIO <?php echo date('Y'); ?> - développeur - <?php echo $age; ?> ans -
        <a
            href="https://www.google.com/maps/search/?api=1&query=Gu%C3%A9rande+France"
            onclick="openMap(event)"
            target="_blank"
            rel="noopener noreferrer"
            class="text-orange-500 hover:underline"
            aria-label="Ouvrir la carte de Guérande"
            >
              Guérande (44)
            </a>

            <script>
            function openMap(e) {
              var query = encodeURIComponent('Guérande France');
              var ua = navigator.userAgent || navigator.vendor || window.opera;
              var url;

              // iOS -> Apple Maps
              if (/iPad|iPhone|iPod/.test(ua) && !window.MSStream) {
              url = 'maps://?q=' + query;
              }
              // Android -> geo: or Google Maps app
              else if (/Android/.test(ua)) {
              url = 'geo:0,0?q=' + query;
              }
              // Desktop / fallback -> Google Maps web
              else {
              url = 'https://www.google.com/maps/search/?api=1&query=' + query;
              }

              // Try to open the URL (apps will handle their schemes); fallback to href if blocked
              try {
              window.open(url, '_blank');
              } catch (err) {
              // fallback to the original href
              window.open('https://www.google.com/maps/search/?api=1&query=' + query, '_blank');
              }
              e.preventDefault();
            }
            </script>
        </p>
        
        <p class="max-w-2xl mx-auto text-gray-400 md:mb-12 md:text-lg mb-3 lg:mb-5 lg:text-xl p-6">
          Développeur passionné, je conçois des expériences web et des applications élégantes et performantes. Actuellement en Licence Informatique (développement) à l'IIA Saint-Nazaire.
        </p>
        <div class="rounded-full flex items-center justify-center">
          <div onmousemove="followMouse(this, event)" onmouseleave="resetPosition(this)" class="rounded-full w-fit">
            <a href="#contact" class="btn-verre py-2 px-4">
              Contactez-moi
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================================
         SECTION MON PARCOURS
    ======================================== -->
    <section id="parcours" class="py-8 antialiased md:py-16 px-4 section">
      <h1 class="text-center mb-12 text-4xl font-extrabold leading-none tracking-tight text-white md:text-5xl xl:text-6xl">
        Mon parcours
      </h1>

      <!-- Les étapes alternent gauche / droite automatiquement (voir .timeline dans styles.css) -->
      <div class="timeline">

        <!-- Alternance Astraga -->
        <div class="timeline-item">
          <div class="timeline-logo">
            <svg viewBox="0 0 169 169" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" class="w-full h-full">
  <title>Slice</title>
  <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
  <path d="M84.29,168.58 C37.81,168.58 0,130.77 0,84.29 C0,37.81 37.81,0 84.29,0 C130.77,0 168.58,37.81 168.58,84.29 C168.58,130.77 130.77,168.58 84.29,168.58 Z M84.29,14 C45.53,14 14,45.53 14,84.29 C14,123.05 45.53,154.58 84.29,154.58 C123.05,154.58 154.58,123.05 154.58,84.29 C154.58,45.53 123.05,14 84.29,14 Z" id="Shape" fill="#6C63FC" fill-rule="nonzero"></path>
  <circle id="Oval" fill="#6C63FC" fill-rule="nonzero" cx="84.29" cy="97.68" r="7.61"></circle>
  <polygon id="Path" fill="#6C63FC" fill-rule="nonzero" points="71.5 90.05 84.29 55.17 97.07 90.05 102.45 104.87 107.11 117.77 123.48 117.77 91.82 34.14 76.76 34.14 45.1 117.77 61.47 117.77 66.13 104.87"></polygon>
  </g>
  </svg>
          </div>
          <div class="glass-card timeline-card">
            <p class="text-orange-500 text-sm md:text-base">Septembre 2025 - Actuellement</p>
            <h2 class="mt-1 text-lg font-bold leading-snug text-white md:text-xl">
            <span class="block text-sm font-semibold text-gray-400">ALTERNANCE</span>
            Astraga <span class="block text-sm font-normal text-gray-300 md:text-base">La Baule</span>
            </h2>
            <p class="mt-2 text-gray-400 text-sm md:text-base">Développement Symfony (agence spécialisée WordPress, mission Symfony)</p>
          </div>
        </div>

        <!-- Licence Informatique -->
        <div class="timeline-item">
          <div class="timeline-logo timeline-logo-full">
            <img src="assets/icons/logo-iia-200x200.png" alt="Logo IIA">
          </div>
          <div class="glass-card timeline-card">
            <p class="text-orange-500 text-sm md:text-base">Dès septembre 2025</p>
            <h2 class="mt-1 text-lg font-bold leading-snug text-white md:text-xl">
            <span class="block text-sm font-semibold text-gray-400">FORMATION</span>
            Licence Informatique option Développement <span class="block text-sm font-normal text-gray-300 md:text-base">IIA Saint-Nazaire</span>
            </h2>
            <p class="mt-2 text-gray-400 text-sm md:text-base">Développement web et logiciel, approfondissement des compétences techniques</p>
          </div>
        </div>

        <!-- Alternance Montaza -->
        <div class="timeline-item">
          <div class="timeline-logo timeline-logo-full">
            <img src="assets/icons/montaza.svg" alt="Logo Montaza">
          </div>
          <div class="glass-card timeline-card">
            <p class="text-orange-500 text-sm md:text-base">Septembre 2024 - Août 2025</p>
            <h2 class="mt-1 text-lg font-bold leading-snug text-white md:text-xl">
            <span class="block text-sm font-semibold text-gray-400">ALTERNANCE</span>
            Atlantis Montaza <span class="block text-sm font-normal text-gray-300 md:text-base">Trignac</span>
            </h2>
            <p class="mt-2 text-gray-400 text-sm md:text-base">Dev Web PGI interne</p>
          </div>
        </div>

        <!-- Stage Pixelcréation -->
        <div class="timeline-item">
          <div class="timeline-logo">
            <img src="assets/icons/fireverif.svg" alt="Logo Fireverif">
          </div>
          <div class="glass-card timeline-card">
            <p class="text-orange-500 text-sm md:text-base">10/06/2024 - 19/07/2024</p>
            <h2 class="mt-1 text-lg font-bold leading-snug text-white md:text-xl">
            <span class="block text-sm font-semibold text-gray-400">STAGE</span>
            PIXELCRÉATION <span class="block text-sm font-normal text-gray-300 md:text-base">Savenay</span>
            </h2>
            <p class="mt-2 text-gray-400 text-sm md:text-base">Dev Web - application pompiers pour le sdis 44 FIREVERIF</p>
          </div>
        </div>

        <!-- Formation BTS SIO -->
        <div class="timeline-item" title="BTS Service Informatiques aux Organisations option Solutions Logicielles des Applications Métiers">
          <div class="timeline-logo timeline-logo-full">
            <img src="assets/icons/logo-iia-200x200.png" alt="Logo IIA">
          </div>
          <div class="glass-card timeline-card">
            <p class="text-orange-500 text-sm md:text-base">Septembre 2023 - Actuellement</p>
            <h2 class="mt-1 text-lg font-bold leading-snug text-white md:text-xl">
            <span class="block text-sm font-semibold text-gray-400">FORMATION</span>
            BTS SIO option SLAM <span class="block text-sm font-normal text-gray-300 md:text-base">Institut Informatique Appliquée, Saint-Nazaire</span>
            </h2>
            <p class="mt-2 text-gray-400 text-sm md:text-base">Service Informatiques aux Organisations - Développement</p>
          </div>
        </div>

        <!-- Bac Général -->
        <div class="timeline-item">
          <div class="timeline-logo timeline-logo-full">
            <img src="assets/icons/galilee.png" alt="Logo Galilée">
          </div>
          <div class="glass-card timeline-card">
            <p class="text-orange-500 text-sm md:text-base">2023</p>
            <h2 class="mt-1 text-lg font-bold leading-snug text-white md:text-xl">
            <span class="block text-sm font-semibold text-gray-400">FORMATION</span>
            Bac Général <span class="block text-sm font-normal text-gray-300 md:text-base">Guérande</span>
            </h2>
            <p class="mt-2 text-gray-400 text-sm md:text-base">Maths - Physique-Chimie - Science de l'ingénieur</p>
          </div>
        </div>
      </div>
    </section>



    <!-- ========================================
         SECTION EXPÉRIENCE & PROJETS
    ======================================== -->
    <section id="experience" class="px-4 flex flex-col items-center justify-center py-8 antialiased md:py-16 section">
      <!-- Projets professionnels -->
      <div class="section w-full" id="experience_professionnelle">
        <h1 class="text-center mb-8 text-4xl font-extrabold leading-tight tracking-tight text-white md:text-5xl xl:text-6xl">
          Mon expérience<br>
          <span class="text-orange-600 text-3xl md:text-4xl xl:text-5xl">Mes projets<br>Professionnels</span>
        </h1>
        <div class="project-grid">
          <?php
          $project = $projects[0];
          include 'includes/projet-preview.php';
          $project = $projects[1];
          include 'includes/projet-preview.php';
          ?>
        </div>
      </div>

      <!-- Projets personnels -->
      <div class="section w-full" id="experience_personnelle">
        <h1 class="text-center mb-8 text-4xl font-extrabold leading-tight tracking-tight text-white md:text-5xl xl:text-6xl">
          <br>
          <span class="text-orange-600 text-3xl md:text-4xl xl:text-5xl">Mes projets<br>Personnels</span>
        </h1>
        <div class="project-grid">
          <?php
          $project = $projects[4];
          include 'includes/projet-preview.php';
          ?>
        </div>
      </div>

      <!-- Projets étudiants -->
      <div class="section w-full" id="experience_etudiante">
        <h1 class="text-center mb-8 text-4xl font-extrabold leading-tight tracking-tight text-white md:text-5xl xl:text-6xl">
          <br>
          <span class="text-orange-600 text-3xl md:text-4xl xl:text-5xl">Mes projets<br>Étudiants</span>
        </h1>
        <div class="project-grid">
          <?php
          $project = $projects[2];
          include 'includes/projet-preview.php';
          $project = $projects[3];
          include 'includes/projet-preview.php';
          ?>
        </div>
      </div>
    </section>



    <!-- ========================================
         SECTION COMPÉTENCES & TECHNOLOGIES
    ======================================== -->
    <?php include 'includes/section-technos.php'; ?>



    <!-- ========================================
         SECTION CONTACT
    ======================================== -->
    <section id="contact" class="flex flex-col items-center justify-center py-8 antialiased md:py-16 section px-4">
      <div class="w-full max-w-2xl">
        <h1 class="text-center mb-4 text-4xl font-extrabold leading-none tracking-tight text-white md:text-5xl xl:text-6xl">
          Contact
        </h1>

        <!-- Informations de contact direct -->
        <p class="text-center text-gray-400">Envoyez-moi un mail :</p>
        <p class="text-center text-white text-xl py-4">
          <a href="mailto:parizetm@free.fr" class="hover:text-orange-600 transition duration-300">
            parizetm@free.fr
          </a>
        </p>
        <p class="text-center text-gray-400">Ou remplissez le formulaire ci-dessous :</p>

        <?php
        // Récupération des données du formulaire en cas d'erreur
        $formData = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : ['name' => '', 'email' => '', 'sujet' => '', 'message' => ''];
        unset($_SESSION['form_data']);
        ?>

        <!-- Formulaire de contact -->
        <form action="send_contact.php" method="post" class="glass-card w-full max-w-2xl mx-auto mt-6 text-gray-300 p-5 md:p-8">
          <div class="mb-4">
            <input
              type="text"
              id="name"
              name="name"
              value="<?php echo htmlspecialchars($formData['name']); ?>"
              class="champ-verre"
              required
              placeholder="Votre nom"
              maxlength="255" />
          </div>
          <div class="mb-4">
            <input
              type="email"
              id="email"
              name="email"
              value="<?php echo htmlspecialchars($formData['email']); ?>"
              class="champ-verre"
              required
              placeholder="Votre adresse e-mail"
              maxlength="255" />
          </div>
          <div class="mb-4">
            <input
              type="text"
              id="sujet"
              name="sujet"
              value="<?php echo htmlspecialchars($formData['sujet']); ?>"
              class="champ-verre"
              required
              placeholder="Sujet"
              maxlength="255" />
          </div>
          <div class="mb-4">
            <textarea
              id="message"
              name="message"
              rows="4"
              class="champ-verre"
              required
              placeholder="Votre message..."><?php echo htmlspecialchars($formData['message']); ?></textarea>
          </div>
          <?php
        // Affichage des messages de succès
        if (isset($_SESSION['contact_success'])) {
          echo '<div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-lg mb-4">';
          echo '<p>' . htmlspecialchars($_SESSION['contact_success']) . '</p>';
          echo '</div>';
          unset($_SESSION['contact_success']);
        }

        // Affichage des erreurs
        if (isset($_SESSION['contact_errors'])) {
          echo '<div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-lg mb-4">';
          echo '<ul class="list-disc list-inside">';
          foreach ($_SESSION['contact_errors'] as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
          }
          echo '</ul>';
          echo '</div>';
          unset($_SESSION['contact_errors']);
        }
        ?>
          <div class="flex items-center justify-center">
            
            <div onmousemove="followMouse(this, event)" onmouseleave="resetPosition(this)">
              <button
                type="submit"
                class="btn-verre py-2 px-4">
                Envoyer
              </button>
            </div>
          </div>
        </form>
      </div>
    </section>
  </div>


  <!-- ========================================
       SIDEBAR DE NAVIGATION
  ======================================== -->
  <div class="text-gray-300 hidden md:block border-l-2 border-stone-700 h-[70vh] sticky top-30 py-6 pl-4 xl:pl-6">
    <div class="sticky top-50 font-bold text-sm xl:text-base">
      <!-- Menu de navigation principal -->
      <ul class="nav-menu-list space-y-1 xl:space-y-1.5">
        <li class="nav-item flex items-center gap-3 opacity-50 hover:opacity-100 group transition-all duration-300">
          <div class="h-1 w-6 xl:w-8 bg-gradient-to-r from-orange-600 from-30% to-yellow-400 to-60% rounded-lg group-hover:w-10 xl:group-hover:w-12 transition-all duration-300"></div>
          <a href="#about" class="nav-link1 whitespace-nowrap">À propos</a>
        </li>
        <li class="nav-item flex items-center gap-3 opacity-50 hover:opacity-100 group transition-all duration-300">
          <div class="h-1 w-6 xl:w-8 bg-gradient-to-r from-orange-600 from-30% to-yellow-400 to-60% rounded-lg group-hover:w-10 xl:group-hover:w-12 transition-all duration-300"></div>
          <a href="#parcours" class="nav-link1 whitespace-nowrap">Mon parcours</a>
        </li>
        <li class="nav-item flex flex-col opacity-50 hover:opacity-100 group transition-all duration-300" id="parent_li">
          <div class="flex items-center gap-3">
            <div class="h-1 w-6 xl:w-8 bg-gradient-to-r from-orange-600 from-30% to-yellow-400 to-60% rounded-lg group-hover:w-10 xl:group-hover:w-12 transition-all duration-300"></div>
            <a href="#experience" class="whitespace-nowrap">Mon expérience</a>
          </div>
          <!-- Sous-menu -->
          <ul class="ml-6 xl:ml-8 font-normal space-y-1 xl:space-y-1.5 mt-1">
            <li class="flex items-center gap-2 xl:gap-3 opacity-50 hover:opacity-100 group">
              <div class="h-1 w-3 xl:w-4 bg-gradient-to-r from-orange-600 from-30% to-yellow-400 to-60% rounded-lg group-hover:w-5 xl:group-hover:w-6 transition-all duration-300"></div>
              <a href="#experience_professionnelle" class="nav-link-2 whitespace-nowrap">Professionnelle</a>
            </li>
            <li class="flex items-center gap-2 xl:gap-3 opacity-50 hover:opacity-100 group">
              <div class="h-1 w-3 xl:w-4 bg-gradient-to-r from-orange-600 from-30% to-yellow-400 to-60% rounded-lg group-hover:w-5 xl:group-hover:w-6 transition-all duration-300"></div>
              <a href="#experience_personnelle" class="nav-link-2 whitespace-nowrap">Personnelle</a>
            </li>
            <li class="flex items-center gap-2 xl:gap-3 opacity-50 hover:opacity-100 group">
              <div class="h-1 w-3 xl:w-4 bg-gradient-to-r from-orange-600 from-30% to-yellow-400 to-60% rounded-lg group-hover:w-5 xl:group-hover:w-6 transition-all duration-300"></div>
              <a href="#experience_etudiante" class="nav-link-2 whitespace-nowrap">Étudiante</a>
            </li>
          </ul>
        </li>
        <li class="nav-item flex items-center gap-3 opacity-50 hover:opacity-100 group transition-all duration-300">
          <div class="h-1 w-6 xl:w-8 bg-gradient-to-r from-orange-600 from-30% to-yellow-400 to-60% rounded-lg group-hover:w-10 xl:group-hover:w-12 transition-all duration-300"></div>
          <a href="#competences" class="nav-link1">Ma Toolbox</a>
        </li>
        <li class="nav-item flex items-center gap-3 opacity-50 hover:opacity-100 group transition-all duration-300">
          <div class="h-1 w-6 xl:w-8 bg-gradient-to-r from-orange-600 from-30% to-yellow-400 to-60% rounded-lg group-hover:w-10 xl:group-hover:w-12 transition-all duration-300"></div>
          <a href="#contact" class="nav-link1">Contact</a>
        </li>
      </ul>
      
      <style>
        /* Effet de compactage et écartement au hover */
        .nav-menu-list:has(.nav-item:hover) .nav-item:not(:hover) {
          margin-top: 0.15rem;
          margin-bottom: 0.15rem;
        }
        
        .nav-menu-list .nav-item:hover {
          margin-top: 1rem;
          margin-bottom: 1rem;
        }
        
        @media (min-width: 1280px) {
          .nav-menu-list:has(.nav-item:hover) .nav-item:not(:hover) {
            margin-top: 0.2rem;
            margin-bottom: 0.2rem;
          }
          
          .nav-menu-list .nav-item:hover {
            margin-top: 1.5rem;
            margin-bottom: 1.5rem;
          }
        }
      </style>

      <!-- Liens sociaux -->
      <div class="flex items-center mt-6 xl:mt-8 gap-3 xl:gap-4">
        <a href="https://github.com/ParizetM" target="_blank">
          <img src="assets/icons/github.svg" alt="GitHub" class="w-6 h-6 xl:w-7 xl:h-7 mt-4 transition duration-300 opacity-50 hover:opacity-100 hover:scale-110" />
        </a>
        <a href="https://www.linkedin.com/in/martin-parizet/" target="_blank">
          <img src="assets/icons/linkedin.svg" alt="LinkedIn" class="w-9 h-9 xl:w-10 xl:h-10 mt-4 transition duration-300 opacity-50 hover:opacity-100 hover:scale-110" />
        </a>
      </div>

      <!-- Informations de contact -->
      <div class="flex flex-col gap-2 xl:gap-3 mt-6 xl:mt-8 text-orange-600 text-sm">
        <a href="mailto:parizetm@free.fr" class="opacity-50 hover:opacity-100 transition-opacity duration-300">parizetm@free.fr</a>
        <a href="tel:+33651051650" class="opacity-50 hover:opacity-100 transition-opacity duration-300">+33 (0)6 51 05 16 50</a>
      </div>
    </div>
  </div>
</div>