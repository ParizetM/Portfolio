<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgfaRythmo - Portfolio Martin Parizet</title>
    <link rel="stylesheet" href="https://unpkg.com/photoswipe@5/dist/photoswipe.css">
    <script src="https://unpkg.com/photoswipe@5/dist/photoswipe.umd.min.js"></script>
</head>
<div class="pswp" tabindex="-1" role="dialog" aria-hidden="true"></div>

<body class="bg-stone-900 text-white">
    <!-- Background circles for visual interest -->
    <div class="circle top-20 left-10 bg-orange-600/20"></div>
    <div class="circle top-160 right-0 bg-yellow-400/20"></div>
    <div class="circle top-340 right-120 bg-yellow-400/20"></div>
    <div class="circle top-640 right-160 bg-yellow-400/20"></div>

    <div class="container mx-auto px-4 py-8 max-w-5xl">
        <!-- Navigation back to projects -->
        <div class="mb-8 mt-24">
            <a href="index.php?page=projets" class="flex items-center text-orange-500 hover:text-yellow-400 transition duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Retour aux projets
            </a>
        </div>

        <!-- Project header -->
        <header class="mb-12">
            <h1 class="text-3xl font-extrabold leading-none tracking-tight text-white md:text-5xl xl:text-6xl mb-4 flex items-center">
                <img src="<?= $project['logo'] ?>" alt="logo" class="mr-4 h-16 w-auto object-contain">
                <?= $project['title'] ?>
            </h1>
            <div class="flex flex-wrap gap-3 mb-6">
                <?php foreach ($project['technologies'] as $nom_techno) {
                    include 'base.php';
                } ?>
            </div>
            <p class="text-gray-400 text-xl max-w-3xl">
                Application web de création de bandes rythmo pour le doublage vidéo. Écrire ses répliques, les placer à l'image près, les rejouer sous la vidéo — dans le navigateur, sans rien installer.
            </p>
        </header>

        <!-- Project details -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
            <div class="lg:col-span-2" id="gallery1">
                <?php $mainImage = file_exists(__DIR__ . '/medias/editeur.png') ? 'projets/4/medias/editeur.png' : 'projets/4/medias/og-placeholder.png'; ?>
                <a href="<?= $mainImage ?>" data-pswp-width="1600" data-pswp-height="850" target="_blank">
                    <img src="<?= $mainImage ?>" alt="L'éditeur de bande rythmo d'AgfaRythmo" class="rounded-lg shadow-lg w-full object-cover h-auto hover:opacity-75 transition duration-300">
                </a>
            </div>
            <div class="bg-stone-800/50 p-6 rounded-lg">
                <h2 class="text-2xl font-bold mb-4 text-orange-500">Détails du projet</h2>

                <div class="mb-4">
                    <h3 class="text-gray-400 mb-1">Période</h3>
                    <p class="text-white">Août 2025 - Actuellement (13 mois, 800+ commits)</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-gray-400 mb-1">Client/Contexte</h3>
                    <p class="text-white">Projet personnel, développé et hébergé en autonomie</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-gray-400 mb-1">Mon rôle</h3>
                    <p class="text-white">Conception, développement full-stack, infrastructure et déploiement</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-gray-400 mb-1">Liens</h3>
                    <div class="flex flex-col gap-3 mt-2">
                        <a href="https://agfarythmo.agfagoofay.fr/" target="_blank" class="text-orange-500 hover:text-yellow-400 transition duration-300 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M3.9 12c0-1.71 1.39-3.1 3.1-3.1h4V7H7c-2.76 0-5 2.24-5 5s2.24 5 5 5h4v-1.9H7c-1.71 0-3.1-1.39-3.1-3.1zM8 13h8v-2H8v2zm9-6h-4v1.9h4c1.71 0 3.1 1.39 3.1 3.1s-1.39 3.1-3.1 3.1h-4V17h4c2.76 0 5-2.24 5-5s-2.24-5-5-5z"></path>
                            </svg>
                            agfarythmo.agfagoofay.fr
                        </a>
                        <a href="https://github.com/ParizetM/agfaRythmo" target="_blank" class="text-orange-500 hover:text-yellow-400 transition duration-300 flex items-center">
                            <img src="assets/icons/github.svg" alt="" class="h-5 w-5 mr-1 shrink-0">
                            ParizetM/agfaRythmo
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Project description -->
        <section class="mb-12">
            <h2 class="text-3xl font-bold mb-6 text-white">Le projet</h2>
            <div class="prose prose-lg prose-invert max-w-none">
                <p class="text-gray-300 mb-4">
                    La bande rythmo, c'est ce ruban de texte qui défile sous l'image en studio de doublage et sur lequel le comédien cale sa voix. C'est l'outil central du métier, et pourtant il reste enfermé dans des logiciels de bureau lourds, chers, souvent réservés aux studios installés. Toute une communauté — le fandub, les écoles, les traducteurs — travaille avec des moyens détournés faute de mieux.
                </p>
                <p class="text-gray-300 mb-4">
                    AgfaRythmo répond à ce manque : on importe une vidéo, on écrit les répliques, on les place à l'image près sur une à dix lignes, on attribue des personnages colorés, et on rejoue le tout parfaitement synchronisé sous la vidéo. Le tout dans un navigateur, à plusieurs en temps réel, sur ordinateur comme sur tablette. Un pipeline d'intelligence artificielle entièrement auto-hébergé peut même extraire automatiquement les dialogues d'une vidéo : séparation des voix, transcription, identification des personnages, création des timecodes.
                </p>
                <p class="text-gray-300 mb-4">
                    C'est mon projet le plus ambitieux : treize mois de développement en continu, plus de 800 commits, entièrement seul — du composant Vue jusqu'à l'administration du serveur. J'y ai touché à tout : conception produit, back-end Laravel, interface, intégration de modèles d'IA, orchestration Docker, RGPD, et même le démarchage des premiers utilisateurs.
                </p>
            </div>
        </section>

        <!-- Features/Functionalities -->
        <section class="mb-12">
            <h2 class="text-3xl font-bold mb-6 text-white">Fonctionnalités</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-stone-800/50 p-6 rounded-lg">
                    <div class="flex items-center mb-4">
                        <div class="bg-orange-600 p-2 rounded-lg mr-4">
                            <img src="assets/icons/subtitles_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                        </div>
                        <h3 class="text-xl font-bold text-white">Éditeur de bande rythmo</h3>
                    </div>
                    <p class="text-gray-300">
                        Bande de une à dix lignes défilant en synchronisation parfaite avec la vidéo, avec placement des répliques à l'image près, séparateurs de texte, personnages aux couleurs personnalisables et annulation illimitée. C'est le cœur de l'application, celui sur lequel s'est concentré l'essentiel du travail de précision.
                    </p>
                </div>

                <div class="bg-stone-800/50 p-6 rounded-lg">
                    <div class="flex items-center mb-4">
                        <div class="bg-orange-600 p-2 rounded-lg mr-4">
                            <img src="assets/icons/auto_awesome_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                        </div>
                        <h3 class="text-xl font-bold text-white">Extraction automatique des dialogues</h3>
                    </div>
                    <p class="text-gray-300">
                        Un pipeline en six étapes qui isole la voix de la musique, transcrit la parole en douze langues, identifie qui parle et pose les timecodes tout seul. Whisper, Demucs et la diarisation tournent sur mon propre serveur : aucune donnée utilisateur ne part chez un tiers.
                    </p>
                </div>

                <div class="bg-stone-800/50 p-6 rounded-lg">
                    <div class="flex items-center mb-4">
                        <div class="bg-orange-600 p-2 rounded-lg mr-4">
                            <img src="assets/icons/graphic_eq_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                        </div>
                        <h3 class="text-xl font-bold text-white">Repères de parole et changements de plan</h3>
                    </div>
                    <p class="text-gray-300">
                        Détection acoustique des débuts de parole et des changements de plan, affichés comme des aimants sur la bande. Ils ne créent rien et ne déplacent rien : l'adaptateur garde la main, il gagne seulement en précision et en vitesse de calage.
                    </p>
                </div>

                <div class="bg-stone-800/50 p-6 rounded-lg">
                    <div class="flex items-center mb-4">
                        <div class="bg-orange-600 p-2 rounded-lg mr-4">
                            <img src="assets/icons/groups_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                        </div>
                        <h3 class="text-xl font-bold text-white">Collaboration en temps réel</h3>
                    </div>
                    <p class="text-gray-300">
                        Invitations par e-mail avec trois niveaux de permissions, et surtout des curseurs de présence : on voit en direct où travaillent les autres sur la bande, avec la possibilité de se téléporter à leur position. Le tout sans serveur temps réel, par un polling maîtrisé.
                    </p>
                </div>

                <div class="bg-stone-800/50 p-6 rounded-lg">
                    <div class="flex items-center mb-4">
                        <div class="bg-orange-600 p-2 rounded-lg mr-4">
                            <img src="assets/icons/download_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                        </div>
                        <h3 class="text-xl font-bold text-white">Export vidéo et sauvegarde</h3>
                    </div>
                    <p class="text-gray-300">
                        Export d'un MP4 avec la bande incrustée et filigrane personnalisable, export de sous-titres par personnage, et un format de sauvegarde propriétaire qui embarque le projet complet — vidéo et audios compris — pour le réimporter à l'identique.
                    </p>
                </div>

                <div class="bg-stone-800/50 p-6 rounded-lg">
                    <div class="flex items-center mb-4">
                        <div class="bg-orange-600 p-2 rounded-lg mr-4">
                            <img src="assets/icons/translate_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                        </div>
                        <h3 class="text-xl font-bold text-white">Traduction automatique</h3>
                    </div>
                    <p class="text-gray-300">
                        Traduction des répliques via plusieurs moteurs interchangeables, dont un fonctionnant entièrement hors-ligne. Pratique pour dégrossir une adaptation depuis une version originale avant de la retravailler à la main.
                    </p>
                </div>
            </div>
        </section>

        <!-- Screenshots/Gallery -->
        <?php
        $galerie = [
            'personnages.png'   => 'Gestion des personnages et de leurs couleurs',
            'extraction_ia.png' => "Extraction automatique des dialogues en cours",
            'collaboration.png' => 'Curseurs de présence des collaborateurs',
            'timeline.png'      => 'Timeline et changements de plan',
            'export.png'        => "Écran d'export vidéo",
        ];
        $galerie = array_filter($galerie, fn($legende, $fichier) => file_exists(__DIR__ . '/medias/' . $fichier), ARRAY_FILTER_USE_BOTH);
        ?>
        <?php if (!empty($galerie)): ?>
            <section class="mb-12">
                <h2 class="text-3xl font-bold mb-6 text-white">Galerie</h2>
                <div id="gallery" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach ($galerie as $fichier => $legende): ?>
                        <a href="projets/4/medias/<?= $fichier ?>" data-pswp-width="1600" data-pswp-height="850" target="_blank">
                            <img src="projets/4/medias/<?= $fichier ?>" alt="<?= $legende ?>"
                                class="rounded-lg shadow-lg w-full object-cover hover:opacity-75 transition duration-300">
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- Challenges and Solutions -->
        <section class="mb-12">
            <h2 class="text-3xl font-bold mb-6 text-white">Défis & Solutions</h2>
            <div class="bg-stone-800/50 p-6 rounded-lg mb-6">
                <h3 class="text-xl font-bold text-orange-500 mb-3">Défi 1: Garantir que la vidéo exportée soit identique à l'aperçu</h3>
                <p class="text-gray-300 mb-4">
                    L'utilisateur cale sa bande au centième de seconde dans le navigateur. Si l'export vidéo est généré par un rendu serveur écrit séparément, le moindre écart de police, d'espacement ou de synchronisation trahit son travail — et il faut maintenir deux fois la même logique d'affichage, avec la certitude qu'elles finiront par diverger.
                </p>
                <h4 class="text-lg font-semibold text-white mb-2">Solution:</h4>
                <p class="text-gray-300">
                    Plutôt que de réimplémenter le rendu, j'ai fait capturer le vrai composant de l'application. Le serveur ouvre l'interface dans un navigateur sans interface graphique, la fait avancer image par image et envoie chaque capture à FFmpeg, qui remonte le tout avec l'audio d'origine. Zéro duplication : ce qui est à l'écran est exactement ce qui est exporté, définitivement.
                </p>
            </div>

            <div class="bg-stone-800/50 p-6 rounded-lg mb-6">
                <h3 class="text-xl font-bold text-orange-500 mb-3">Défi 2: Un pipeline d'IA trop lent pour être utilisable</h3>
                <p class="text-gray-300 mb-4">
                    L'extraction complète des dialogues tourne à environ deux fois le temps réel : quarante-cinq minutes de calcul pour un épisode de vingt-deux minutes, avec des bornes précises à trois dixièmes de seconde près seulement. Impossible de la lancer systématiquement, et pas assez précise pour du calage fin.
                </p>
                <h4 class="text-lg font-semibold text-white mb-2">Solution:</h4>
                <p class="text-gray-300">
                    J'ai séparé les deux besoins. Pour le calage, une détection acoustique dédiée, bien plus légère, repère les débuts de parole à environ trente millisecondes près et tourne à quatre-vingt-dix fois le temps réel — un rapport de un à quarante-cinq, ce qui permet de la lancer dès la création du projet. Elle reste volontairement non destructive : elle propose des repères, elle ne touche jamais au travail de l'utilisateur. Cette garantie technique est devenue mon meilleur argument face à la crainte, bien réelle dans le milieu, d'être dépossédé par l'IA.
                </p>
            </div>

            <div class="bg-stone-800/50 p-6 rounded-lg">
                <h3 class="text-xl font-bold text-orange-500 mb-3">Défi 3: La bande se figeait sur mobile</h3>
                <p class="text-gray-300 mb-4">
                    Sur tablette et sur téléphone, la bande pouvait se figer définitivement pendant que la vidéo continuait, sans autre solution que de recharger la page. Un défaut rédhibitoire pour un outil censé fonctionner sur tout appareil, et difficile à diagnostiquer car il ne se produisait jamais sur ma machine de développement.
                </p>
                <h4 class="text-lg font-semibold text-white mb-2">Solution:</h4>
                <p class="text-gray-300">
                    J'ai d'abord ajouté un diagnostic pour rendre ces gels visibles au lieu de les subir. La cause était un coût de calcul trop élevé à chaque image : j'ai mis en cache les mesures de texte pour supprimer les recalculs de mise en page, remplacé le rendu réactif du défilement par une manipulation directe de la position, et regroupé les décalages de synchronisation au même endroit. En parallèle, l'éditeur travaille désormais sur une version allégée de la vidéo pour rendre les déplacements instantanés, sans dégrader la qualité de l'export final.
                </p>
            </div>
        </section>

        <!-- What I learned -->
        <section class="mb-12">
            <h2 class="text-3xl font-bold mb-6 text-white">Ce que j'ai appris</h2>
            <div class="bg-gradient-to-r from-stone-800/50 to-stone-700/50 p-6 rounded-lg">
                <p class="text-gray-300 mb-4">
                    C'est le projet qui m'a le plus fait progresser, parce que personne n'était là pour prendre les décisions à ma place. Chaque choix technique, chaque abandon de fonctionnalité et chaque incident en production ont été les miens, du premier commit jusqu'à la mise en ligne.
                </p>
                <div class="mb-6">
                    <h3 class="text-xl font-bold text-orange-500 mb-3">Compétences techniques</h3>
                    <ul class="list-disc pl-6 text-gray-300 space-y-2">
                        <li>Développement d'une application Vue 3 et TypeScript à grande échelle, avec plus d'une centaine de composants</li>
                        <li>Conception d'une API Laravel avec traitements longs en arrière-plan et files d'attente</li>
                        <li>Intégration de modèles d'intelligence artificielle en local, sous forte contrainte de mémoire</li>
                        <li>Optimisation fine des performances d'affichage : mise en cache, suppression des recalculs de mise en page, mesure avant correction</li>
                        <li>Administration d'un serveur de A à Z : Docker, reverse proxy, HTTPS, sauvegardes, déploiement automatisé avec mode maintenance</li>
                        <li>Application concrète du RGPD : consentement, export et suppression des données, purge automatique</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xl font-bold text-orange-500 mb-3">Compétences transversales</h3>
                    <ul class="list-disc pl-6 text-gray-300 space-y-2">
                        <li>Tenir un projet seul sur treize mois, en gardant un rythme de livraison régulier</li>
                        <li>Savoir supprimer une fonctionnalité mal conçue plutôt que s'acharner à la corriger</li>
                        <li>Rédiger des notes de version compréhensibles par des utilisateurs non techniques</li>
                        <li>Aller au contact d'une communauté de métier, écouter ses objections et adapter le produit en conséquence</li>
                        <li>Comprendre un métier que je ne pratique pas, pour concevoir un outil que ses professionnels acceptent d'utiliser</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Navigation back to projects -->
        <div class="text-center">
            <a href="index.php?page=projets" class="inline-block bg-gradient-to-r from-orange-600 to-orange-600 py-2 px-6 rounded-full transition duration-300 hover:shadow-lg hover:to-yellow-400 text-white">
                Voir tous mes projets
            </a>
        </div>
    </div>
    <script type="module">
        import PhotoSwipeLightbox from 'https://unpkg.com/photoswipe@5/dist/photoswipe-lightbox.esm.min.js';
        import PhotoSwipe from 'https://unpkg.com/photoswipe@5/dist/photoswipe.esm.min.js';

        const lightbox = new PhotoSwipeLightbox({
            gallery: '#gallery',
            children: 'a',
            pswpModule: () => import('https://unpkg.com/photoswipe@5/dist/photoswipe.esm.min.js')
        });
        const lightbox1 = new PhotoSwipeLightbox({
            gallery: '#gallery1',
            children: 'a',
            pswpModule: () => import('https://unpkg.com/photoswipe@5/dist/photoswipe.esm.min.js')
        });
        lightbox.on('uiElement:open', () => {
            document.body.style.overflow = 'hidden';
        });
        lightbox.init();
        lightbox1.init();
    </script>

</body>

</html>
