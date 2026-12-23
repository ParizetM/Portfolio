<?php // Fiche du projet 5, affichée par pages/projet.php : $project est disponible ?>
    <!-- Background circles for visual interest -->
    <div class="circle top-20 left-10 text-orange-600/20"></div>
    <div class="circle top-160 right-0 text-yellow-400/20"></div>
    <div class="circle top-340 right-120 text-yellow-400/20"></div>
    <div class="circle top-640 right-160 text-yellow-400/20"></div>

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
                    include 'includes/badge-techno.php';
                } ?>
            </div>
            <p class="text-gray-400 text-xl max-w-3xl">
                Plateforme de défis pour joueurs. On choisit un jeu, on tire une grille d'objectifs à réaliser dedans, et on joue seul ou contre ses amis, en direct dans le navigateur.
            </p>
        </header>

        <!-- Project details -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
            <div class="lg:col-span-2" id="gallery1">
                <a href="projets/5/medias/accueil.jpg" data-pswp-width="1600" data-pswp-height="900" target="_blank">
                    <img src="projets/5/medias/accueil.jpg" alt="Page d'accueil de LootBoard" class="rounded-lg shadow-lg w-full object-cover h-auto hover:opacity-75 transition duration-300">
                </a>
            </div>
            <div class="glass-card p-6">
                <h2 class="text-2xl font-bold mb-4 text-orange-500">Détails du projet</h2>

                <div class="mb-4">
                    <h3 class="text-gray-400 mb-1">Période</h3>
                    <p class="text-white">Novembre 2026 - Actuellement (260+ commits)</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-gray-400 mb-1">Client/Contexte</h3>
                    <p class="text-white">Projet professionnel, mené à deux avec l'auteur du concept</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-gray-400 mb-1">Mon rôle</h3>
                    <p class="text-white">Conception technique, développement full-stack, base de données et déploiement</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-gray-400 mb-1">Lien</h3>
                    <div class="flex flex-col gap-3 mt-2">
                        <a href="https://lootboard.fr/" target="_blank" class="text-orange-500 hover:text-yellow-400 transition duration-300 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M3.9 12c0-1.71 1.39-3.1 3.1-3.1h4V7H7c-2.76 0-5 2.24-5 5s2.24 5 5 5h4v-1.9H7c-1.71 0-3.1-1.39-3.1-3.1zM8 13h8v-2H8v2zm9-6h-4v1.9h4c1.71 0 3.1 1.39 3.1 3.1s-1.39 3.1-3.1 3.1h-4V17h4c2.76 0 5-2.24 5-5s-2.24-5-5-5z"></path>
                            </svg>
                            lootboard.fr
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
                    Le bingo de jeu vidéo est un format apprécié des joueurs et des streamers : une grille d'objectifs à remplir en jouant, et la première ligne complète gagne. LootBoard part de cette idée et l'étend à d'autres formats : l'ascension d'une montagne de cases, la course et la battle royale.
                </p>
                <p class="text-gray-300 mb-4">
                    Le site propose une trentaine de jeux, de Minecraft à Elden Ring, et plus de 4 000 objectifs. Chaque grille est tirée au sort selon le jeu, la difficulté et la taille choisis. On joue gratuitement et sans compte, seul, en équipe ou les uns contre les autres.
                </p>
                <p class="text-gray-300 mb-4">
                    Je m'occupe de toute la partie technique : interface, base de données, temps réel, sécurité, tests et mise en ligne. Le site est disponible en français et en anglais, et continue d'évoluer.
                </p>
            </div>
        </section>

        <!-- Features/Functionalities -->
        <section class="mb-12">
            <h2 class="text-3xl font-bold mb-6 text-white">Fonctionnalités</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="glass-card p-6">
                    <div class="flex items-center mb-4">
                        <div class="bg-orange-600 p-2 rounded-lg mr-4">
                            <img src="assets/icons/auto_awesome_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                        </div>
                        <h3 class="text-xl font-bold text-white">Tirage équilibré</h3>
                    </div>
                    <p class="text-gray-300">
                        Un algorithme choisit les objectifs selon la difficulté, la durée et les extensions possédées, puis les répartit pour qu'aucune ligne ne soit plus facile que les autres. Un même code redonne toujours la même grille, ce qui permet de la partager.
                    </p>
                </div>

                <div class="glass-card p-6">
                    <div class="flex items-center mb-4">
                        <div class="bg-orange-600 p-2 rounded-lg mr-4">
                            <img src="assets/icons/groups_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                        </div>
                        <h3 class="text-xl font-bold text-white">Salons en temps réel</h3>
                    </div>
                    <p class="text-gray-300">
                        On invite ses amis avec un code ou un lien, et chaque case cochée apparaît aussitôt chez les autres. Chacun pour soi, en équipes ou en coopération, avec des spectateurs et une revanche en un clic.
                    </p>
                </div>

                <div class="glass-card p-6">
                    <div class="flex items-center mb-4">
                        <div class="bg-orange-600 p-2 rounded-lg mr-4">
                            <img src="assets/icons/grille.svg" alt="">
                        </div>
                        <h3 class="text-xl font-bold text-white">Quatre modes de jeu</h3>
                    </div>
                    <p class="text-gray-300">
                        Bingo, Summit, Course et Battle Royale : quatre façons de jouer construites sur le même socle, chacune avec sa grille et ses conditions de victoire.
                    </p>
                </div>

                <div class="glass-card p-6">
                    <div class="flex items-center mb-4">
                        <div class="bg-orange-600 p-2 rounded-lg mr-4">
                            <img src="assets/icons/graphic_eq_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                        </div>
                        <h3 class="text-xl font-bold text-white">Outils pour streamers</h3>
                    </div>
                    <p class="text-gray-300">
                        Un affichage transparent à intégrer dans OBS, mis à jour en direct pendant la partie, le code du salon masqué à l'écran et un lien pour les spectateurs.
                    </p>
                </div>

                <div class="glass-card p-6">
                    <div class="flex items-center mb-4">
                        <div class="bg-orange-600 p-2 rounded-lg mr-4">
                            <img src="assets/icons/package_2_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                        </div>
                        <h3 class="text-xl font-bold text-white">Studio de création</h3>
                    </div>
                    <p class="text-gray-300">
                        Chacun peut créer son propre jeu : objectifs, icônes, difficultés et catégories, avec import et export Excel. Un mode simple guide les débutants, un mode expert donne accès à tous les réglages.
                    </p>
                </div>

                <div class="glass-card p-6">
                    <div class="flex items-center mb-4">
                        <div class="bg-orange-600 p-2 rounded-lg mr-4">
                            <img src="assets/icons/monitoring_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                        </div>
                        <h3 class="text-xl font-bold text-white">Profils et progression</h3>
                    </div>
                    <p class="text-gray-300">
                        Expérience, niveaux, succès, liste d'amis et historique des parties pour ceux qui créent un compte, par e-mail ou avec Google, Discord ou Twitch.
                    </p>
                </div>
            </div>
        </section>

        <!-- Screenshots/Gallery -->
        <?php
        $galerie = [
            'jeux.jpg'     => 'Catalogue des jeux',
            'creation.jpg' => "Choix du mode et des joueurs avant une partie",
            'modes.jpg'    => 'Les modes de jeu',
            'joueurs.jpg'  => 'Solo, versus, lockout ou coopération',
            'studio.jpg'   => 'Présentation du Studio de création',
        ];
        ?>
        <section class="mb-12">
            <h2 class="text-3xl font-bold mb-6 text-white">Galerie</h2>
            <div id="gallery" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($galerie as $fichier => $legende): ?>
                    <a href="projets/5/medias/<?= $fichier ?>" data-pswp-width="1600" data-pswp-height="900" target="_blank">
                        <img src="projets/5/medias/<?= $fichier ?>" alt="<?= $legende ?>" loading="lazy"
                            class="rounded-lg shadow-lg w-full object-cover hover:opacity-75 transition duration-300">
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Challenges and Solutions -->
        <section class="mb-12">
            <h2 class="text-3xl font-bold mb-6 text-white">Défis & Solutions</h2>
            <div class="glass-card p-6 mb-6">
                <h3 class="text-xl font-bold text-orange-500 mb-3">Défi 1: Des parties multijoueurs sans triche ni conflit</h3>
                <p class="text-gray-300 mb-4">
                    Deux joueurs peuvent cliquer sur la même case au même instant, et un navigateur peut toujours être manipulé. Laisser chaque joueur annoncer lui-même sa victoire n'était pas envisageable.
                </p>
                <h4 class="text-lg font-semibold text-white mb-2">Solution:</h4>
                <p class="text-gray-300">
                    C'est la base de données qui tranche : elle vérifie chaque case prise, applique les règles d'accès et désigne un seul gagnant, même en cas de clics simultanés. Côté joueur, le clic s'affiche tout de suite, puis s'annule si la base le refuse. Le jeu reste fluide sans rien céder sur l'équité.
                </p>
            </div>

            <div class="glass-card p-6 mb-6">
                <h3 class="text-xl font-bold text-orange-500 mb-3">Défi 2: Des grilles aléatoires, mais justes</h3>
                <p class="text-gray-300 mb-4">
                    Un tirage purement aléatoire donne des grilles injustes : une ligne très facile, une autre impossible, ou trois fois le même type d'objectif côte à côte.
                </p>
                <h4 class="text-lg font-semibold text-white mb-2">Solution:</h4>
                <p class="text-gray-300">
                    J'ai écrit un générateur qui fixe d'abord le nombre d'objectifs par difficulté, tire ensuite dans ces quotas, puis déplace les cases jusqu'à équilibrer les lignes. Il donne le même résultat sur tous les navigateurs et sur le serveur, et des tests automatiques le vérifient.
                </p>
            </div>

            <div class="glass-card p-6">
                <h3 class="text-xl font-bold text-orange-500 mb-3">Défi 3: Un site rapide sur un petit serveur</h3>
                <p class="text-gray-300 mb-4">
                    Chaque page était reconstruite à chaque visite, simplement pour afficher le menu du compte. Le serveur travaillait pour rien et les pages mettaient plus de temps à arriver.
                </p>
                <h4 class="text-lg font-semibold text-white mb-2">Solution:</h4>
                <p class="text-gray-300">
                    Les pages publiques sont maintenant préparées à l'avance et identiques pour tous ; les informations du compte se chargent ensuite dans le navigateur. Le calcul par page est passé de 17-35 ms à 5-7 ms.
                </p>
            </div>
        </section>

        <!-- Skills -->
        <section class="mb-12">
            <h2 class="text-3xl font-bold mb-6 text-white">Compétences mises en œuvre</h2>
            <div class="glass-card p-6">
                <ul class="list-disc pl-6 text-gray-300 space-y-2">
                    <li>Développement d'une application Next.js et React en TypeScript, en deux langues</li>
                    <li>Conception d'une base PostgreSQL avec règles d'accès par utilisateur, sur Supabase</li>
                    <li>Synchronisation en temps réel entre plusieurs joueurs</li>
                    <li>Tests automatiques du code et de la base à chaque modification</li>
                    <li>Déploiement continu : GitHub Actions, Docker, reverse proxy et sauvegardes quotidiennes</li>
                    <li>Travail à deux : traduire un concept de jeu en règles, en maquettes puis en fonctionnalités</li>
                </ul>
            </div>
        </section>

        <!-- Navigation back to projects -->
        <div class="text-center">
            <a href="index.php?page=projets" class="inline-block btn-verre py-2 px-6">
                Voir tous mes projets
            </a>
        </div>
    </div>
