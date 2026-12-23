<?php
// Carte d'un projet : attend $project. À placer dans un conteneur .project-grid
$lien = 'index.php?page=projet&id=' . trim($project['id']);
?>
<article class="glass-card project-card">
    <?php if (!empty($project['image'])): ?>
        <div class="project-card-image">
            <img src="<?= $project['image'] ?>" alt="" loading="lazy">
        </div>
    <?php endif; ?>
    <div class="project-card-body">
        <div class="flex items-center gap-3">
            <div class="project-card-logo">
                <img src="<?= trim($project['logo']) ?>" alt="">
            </div>
            <div class="grow min-w-0">
                <h2 class="text-lg xl:text-xl font-bold leading-snug text-white">
                    <!-- Le lien couvre toute la carte (voir .project-card-link) -->
                    <a class="project-card-link" href="<?= $lien ?>"><?= $project['title'] ?></a>
                </h2>
                <p class="text-gray-400 text-sm"><?= $project['location'] ?></p>
            </div>
            <img src="assets/icons/open_in_new.svg" alt="" class="project-card-arrow w-5 h-5 shrink-0 self-start mt-1">
        </div>
        <p class="text-orange-500 text-sm mt-4"><?= $project['date'] ?></p>
        <p class="text-gray-300 mt-1"><?= $project['description'] ?></p>
        <div class="project-card-technos" data-goutte>
            <?php foreach ($project['technologies'] as $tech): ?>
                <?php $nom_techno = $tech;
                include 'includes/badge-techno.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</article>
