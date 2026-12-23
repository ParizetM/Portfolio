<!-- Cercles décoratifs d'arrière-plan -->
<div class="circle top-20 left-10 text-orange-600/20"></div>
<div class="circle top-160 right-0 text-yellow-400/20"></div>
<div class="circle top-160 right-0 text-yellow-400/20"></div>
<div class="circle top-340 right-120 text-yellow-400/20"></div>
<div class="circle top-510 right-50 text-orange-600/20"></div>
<div class="circle top-640 right-160 text-yellow-400/20"></div>
<div class="circle top-780 right-100 text-orange-600/20"></div>
<div class="circle top-880 right-160 text-orange-600/20"></div>
<div class="circle top-1085 right-270 text-orange-600/20"></div>
<div class="circle top-1020 right-50 text-orange-600/20"></div>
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
            <span class="whitespace-nowrap">
              <a href="https://www.google.com/maps/search/?api=1&query=Nantes+France" onclick="openMap(event, 'Nantes France')" target="_blank" rel="noopener noreferrer" class="text-orange-500 hover:underline" aria-label="Ouvrir la carte de Nantes">Nantes</a> -
              <a href="https://www.google.com/maps/search/?api=1&query=Gu%C3%A9rande+France" onclick="openMap(event, 'Guérande France')" target="_blank" rel="noopener noreferrer" class="text-orange-500 hover:underline" aria-label="Ouvrir la carte de Guérande">Guérande</a>
            </span>

            <script>
            function openMap(e, lieu) {
              var query = encodeURIComponent(lieu);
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
          Développeur passionné, je conçois des expériences web et des applications élégantes et performantes. Actuellement en formation Expert DevOps à l'EPSI, en alternance chez Inédis.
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
    <?php include 'includes/section-parcours.php'; ?>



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
          $project = $projects[5];
          include 'includes/projet-preview.php';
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

        <p class="text-center text-gray-400 text-lg">
          Un projet, une alternance, une question ? Écrivez-moi ici ou à
          <a href="mailto:parizetm@free.fr" class="text-white hover:text-orange-600 transition duration-300">parizetm@free.fr</a>
        </p>

        <?php include 'includes/formulaire-contact.php'; ?>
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