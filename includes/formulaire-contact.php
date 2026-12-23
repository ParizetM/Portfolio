<?php
// Retour de send_contact.php quand JavaScript est absent
$retour = $_SESSION['contact'] ?? ['ok' => false, 'erreurs' => [], 'saisie' => []];
unset($_SESSION['contact']);
$valeur = fn($nom) => htmlspecialchars($retour['saisie'][$nom] ?? '');
$erreur = fn($nom) => htmlspecialchars($retour['erreurs'][$nom] ?? '');
// Motif => idée affichée dans le champ message
$motifs = [
    'Recrutement' => 'Votre entreprise, le poste, les dates…',
    'Projet web' => 'Votre idée, vos délais, vos envies…',
    'Collaboration' => 'Ce que vous préparez, et comment je peux aider…',
    'Autre' => 'Je vous écoute !', // ouvre le champ sujet_libre
];
$motifActif = isset($motifs[$retour['saisie']['sujet'] ?? '']) ? $retour['saisie']['sujet'] : 'Recrutement';
?>
<div class="contact glass-card w-full max-w-2xl mx-auto mt-8 p-5 md:p-8 text-gray-300<?= $retour['ok'] ? ' contact-envoye' : '' ?>">
    <form id="form-contact" action="send_contact.php" method="post" <?= $retour['ok'] ? 'inert' : '' ?>>
        <fieldset>
            <legend class="text-white font-bold text-lg mb-3">Vous m'écrivez pour…</legend>
            <div class="contact-motifs" data-goutte data-glisser="pastille">
                <?php foreach ($motifs as $motif => $idee): ?>
                    <label class="liquid-btn">
                        <input type="radio" name="sujet" value="<?= $motif ?>" data-idee="<?= $idee ?>" <?= $motif === $motifActif ? 'checked' : '' ?>>
                        <?= $motif ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <div class="contact-autre">
            <div class="champ">
                <input type="text" id="sujet_libre" name="sujet_libre" value="<?= $valeur('sujet_libre') ?>" class="champ-verre" placeholder="En quelques mots" maxlength="100" aria-describedby="erreur-sujet_libre">
                <label for="sujet_libre">Votre sujet</label>
                <p class="champ-erreur" id="erreur-sujet_libre"><?= $erreur('sujet_libre') ?></p>
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-x-4">
            <div class="champ">
                <input type="text" id="name" name="name" value="<?= $valeur('name') ?>" class="champ-verre" placeholder="Camille Martin" autocomplete="name" maxlength="100" required aria-describedby="erreur-name">
                <label for="name">Votre nom</label>
                <p class="champ-erreur" id="erreur-name"><?= $erreur('name') ?></p>
            </div>
            <div class="champ">
                <input type="email" id="email" name="email" value="<?= $valeur('email') ?>" class="champ-verre" placeholder="camille@exemple.fr" autocomplete="email" maxlength="254" required aria-describedby="erreur-email">
                <label for="email">Votre e-mail</label>
                <p class="champ-erreur" id="erreur-email"><?= $erreur('email') ?></p>
            </div>
        </div>
        <div class="champ">
            <textarea id="message" name="message" rows="4" class="champ-verre" placeholder="<?= $motifs[$motifActif] ?>" maxlength="5000" required aria-describedby="erreur-message"><?= $valeur('message') ?></textarea>
            <label for="message">Votre message</label>
            <p class="champ-erreur" id="erreur-message"><?= $erreur('message') ?></p>
        </div>
        <!-- Piège à robots, hors de l'écran -->
        <div class="contact-piege" aria-hidden="true"><label>Site <input type="text" name="site" tabindex="-1" autocomplete="off"></label></div>
        <p class="contact-echec" role="alert"><?= $erreur('envoi') ?></p>
        <button type="submit" class="btn-verre contact-envoyer">
            <span class="contact-texte">Envoyer</span>
            <svg class="contact-avion" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 2 11 13M22 2l-7 20-4-9-9-4z" /></svg>
        </button>
    </form>
    <div class="contact-merci" role="status" tabindex="-1" <?= $retour['ok'] ? '' : 'inert' ?>>
        <svg viewBox="0 0 52 52" fill="none" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <defs><linearGradient id="degrade-merci"><stop stop-color="#FF4900" /><stop offset="1" stop-color="#FFB822" /></linearGradient></defs>
            <circle cx="26" cy="26" r="23" stroke="url(#degrade-merci)" pathLength="1" />
            <path d="m16 27 7 7 14-15" stroke="white" pathLength="1" />
        </svg>
        <p class="contact-merci-titre text-white text-2xl font-bold">Merci !</p>
        <p class="text-gray-400">Votre message est parti, je vous réponds dès que possible.</p>
        <button type="button" class="contact-encore">Écrire un autre message</button>
    </div>
</div>
<script src="assets/js/contact.js"></script>
