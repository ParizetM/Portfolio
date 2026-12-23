<?php
$directory = 'assets/icons/technos';
$files = array_diff(scandir($directory), array('..', '.'));
$fileNames = array_map(function ($file) {
    return pathinfo($file, PATHINFO_FILENAME);
}, $files);
?>

<!-- Background circles for visual interest -->
<div class="circle top-20 left-10 text-orange-600/20"></div>
<div class="circle top-160 right-0 text-yellow-400/20"></div>


<section class="flex flex-col items-center justify-center py-8 antialiased md:py-16 section mt-16">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-extrabold leading-none tracking-tight text-white md:text-5xl xl:text-6xl">
            Mes Projets
        </h1>
        <p class="max-w-2xl mx-auto text-gray-400 md:mb-6 md:text-lg mb-3 lg:mb-5 lg:text-xl p-4">
            Découvrez tous mes projets professionnels et étudiants
        </p>
    </div>

    <div id="filters-container" class="mb-8 w-full">
        <h2 class="text-xl font-bold text-white text-center py-3 mb-4">Filtrer par technologie</h2>
        <!-- Visible une fois les filtres dépassés (projets.js) : ouvre le panneau par-dessus la page -->
        <button type="button" class="barre-filtres liquid-glass" aria-expanded="false" aria-controls="filters-content">
            Filtres
            <span class="barre-filtres-actif"><?= in_array($_GET['techno'] ?? null, $fileNames, true) ? $_GET['techno'] : 'Tous' ?></span>
            <svg class="barre-filtres-chevron" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <div id="filters-content" class="flex flex-wrap p-4 gap-x-1 gap-y-2 justify-center w-full max-w-4xl mx-auto glass-card" data-goutte data-glisser="pastille">
            <a href="index.php?page=projets" class="puce liquid-btn flex items-center" <?= !isset($_GET['techno']) ? 'aria-current="true"' : '' ?>>
                Tous
            </a>
            <?php
            foreach ($fileNames as $fileName) {
                if (isset($_GET['techno']) && $_GET['techno'] === $fileName) {
                    $isActive = true;
                } else {
                    $isActive = false;
                }
                $nom_techno = $fileName;
                include 'includes/badge-techno.php';
            }
            $isActive = false; // ne concerne pas les technos des cartes
            ?>
        </div>
    </div>

    <div class="project-grid px-4">
        <?php
        $projectCount = 0;

        foreach ($projects as $project) {
            if (isset($_GET['techno']) && !in_array($_GET['techno'], $project['technologies'])) {
                continue; // Skip this project if the technology doesn't match
            }

            $projectCount++;
            include 'includes/projet-preview.php';
        }

        if ($projectCount === 0) {
            echo '<div class="col-span-full text-center py-12">';
            echo '<p class="text-gray-400 text-xl">Aucun projet ne correspond à ce filtre.</p>';
            echo '<a href="index.php?page=projets" class="inline-block mt-4 btn-verre py-2 px-4">Voir tous les projets</a>';
            echo '</div>';
        }
        ?>
    </div>
<script src="assets/js/projets.js"></script>
</section>