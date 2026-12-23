<?php
// Du plus récent au plus ancien. « projet » : id de la fiche liée (facultatif)
$parcours = [
    'experiences' => [
        'titre' => 'Expériences',
        'icone' => 'M9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.500V7M4.5 7h15A1.5 1.5 0 0 1 21 8.500v9a1.5 1.5 0 0 1-1.5 1.500h-15A1.5 1.5 0 0 1 3 17.500v-9A1.5 1.5 0 0 1 4.5 7ZM3 12h18',
        'etapes' => [
            [
                'dates' => '2025 – 2026',
                'type' => 'Alternance',
                'titre' => 'Développeur web junior',
                'lieu' => 'Astraga, La Baule',
                'description' => "Évolution d'applications Symfony, publication d'applications mobiles sur les stores et conception d'une application qui en réunit trois anciennes.",
                'logo' => 'assets/icons/astraga.svg',
            ],
            [
                'dates' => 'Septembre 2024 – août 2025',
                'type' => 'Alternance',
                'titre' => "Développeur d'un ERP",
                'lieu' => 'Atlantis Montaza, Trignac',
                'description' => "Conception et développement en autonomie de l'outil de gestion interne, avec Laravel : stocks, affaires et commandes.",
                'logo' => 'assets/icons/montaza.svg',
                'logo_plein' => true,
                'projet' => 0,
            ],
            [
                'dates' => 'Juin – juillet 2024',
                'type' => 'Stage, 6 semaines',
                'titre' => 'Développeur web',
                'lieu' => 'Pixelcréation, Savenay',
                'description' => "FireVerif : application web pour l'inventaire des véhicules des pompiers du SDIS 44, utilisable sur mobile.",
                'logo' => 'assets/icons/fireverif.svg',
                'projet' => 1,
            ],
        ],
    ],
    'formations' => [
        'titre' => 'Formations',
        'icone' => 'M12 5 2 9.500l10 4.5 10-4.500L12 5ZM6 11.500V16c0 1.2 2.7 3 6 3s6-1.8 6-3v-4.500M22 9.500V15',
        'etapes' => [
            [
                'dates' => '2025 – 2026',
                'type' => 'Licence',
                'titre' => 'Licence Informatique, option Développement',
                'lieu' => 'IIA, Saint-Nazaire',
                'description' => 'Développement web et logiciel, en alternance chez Astraga.',
                'logo' => 'assets/icons/logo-iia-200x200.png',
                'logo_plein' => true,
            ],
            [
                'dates' => '2023 – 2025',
                'type' => 'BTS',
                'titre' => 'BTS SIO, option SLAM',
                'lieu' => 'IIA, Saint-Nazaire',
                'description' => 'Services informatiques aux organisations, solutions logicielles et applications métiers. Deuxième année en alternance chez Atlantis Montaza.',
                'logo' => 'assets/icons/logo-iia-200x200.png',
                'logo_plein' => true,
            ],
            [
                'dates' => '2023',
                'type' => 'Baccalauréat',
                'titre' => 'Bac général',
                'lieu' => 'Lycée Galilée, Guérande',
                'description' => "Maths, physique-chimie et sciences de l'ingénieur.",
                'logo' => 'assets/icons/galilee.png',
                'logo_plein' => true,
            ],
        ],
    ],
];
?>
<section id="parcours" class="py-8 antialiased md:py-16 px-4 section">
  <h1 class="text-center mb-6 text-4xl font-extrabold leading-none tracking-tight text-white md:text-5xl xl:text-6xl">
    Mon parcours
  </h1>

  <div class="parcours">
    <div class="parcours-filtres" role="radiogroup" aria-label="Afficher" data-goutte data-glisser="pastille">
      <?php foreach (['tout' => 'Tout', 'experiences' => 'Expériences', 'formations' => 'Formations'] as $valeur => $nom): ?>
        <label class="liquid-btn">
          <input type="radio" name="parcours" value="<?= $valeur ?>" autocomplete="off" <?= $valeur === 'tout' ? 'checked' : '' ?>>
          <?= $nom ?>
        </label>
      <?php endforeach; ?>
    </div>

    <div class="parcours-colonnes">
      <?php foreach ($parcours as $cle => $colonne): ?>
        <div class="parcours-colonne parcours-<?= $cle ?>">
          <h2 class="parcours-titre">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?= $colonne['icone'] ?>" /></svg>
            <?= $colonne['titre'] ?>
          </h2>
          <div class="timeline">
            <?php foreach ($colonne['etapes'] as $etape): ?>
              <div class="timeline-item">
                <div class="timeline-logo <?= !empty($etape['logo_plein']) ? 'timeline-logo-full' : '' ?>">
                  <img src="<?= $etape['logo'] ?>" alt="">
                </div>
                <div class="glass-card timeline-card">
                  <p class="flex flex-wrap justify-between gap-x-3 text-sm">
                    <span class="timeline-dates"><?= $etape['dates'] ?></span>
                    <span class="text-gray-400"><?= $etape['type'] ?></span>
                  </p>
                  <h3 class="mt-1 text-lg font-bold leading-snug text-white"><?= $etape['titre'] ?></h3>
                  <p class="text-sm text-gray-300"><?= $etape['lieu'] ?></p>
                  <p class="mt-2 text-sm text-gray-400"><?= $etape['description'] ?></p>
                  <?php if (isset($etape['projet'])): ?>
                    <a href="index.php?page=projet&id=<?= $etape['projet'] ?>" class="inline-block mt-3 text-sm font-semibold text-white hover:text-yellow-400" aria-label="Voir le projet, <?= $etape['lieu'] ?>">Voir le projet →</a>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<script src="assets/js/parcours.js"></script>
