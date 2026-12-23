<?php
// Copier ce fichier en config-mail.php (ignoré par git), puis y mettre le mot de passe de la boîte mail.
// Sans config-mail.php : en ligne, l'envoi passe par mail() ; en local, il est refusé avec un message clair.
return [
    'serveur' => 'ssl://ssl0.ovh.net:465',
    'utilisateur' => 'martin.parizet@agfagoofay.fr', // sert aussi d'expéditeur
    'mot_de_passe' => '',
    'destinataire' => 'martin.parizet@agfagoofay.fr', // où recevoir les messages
];
