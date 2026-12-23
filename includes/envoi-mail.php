<?php
// Envoi des messages du formulaire : par SMTP si config-mail.php est rempli, sinon par mail()

/** Lève une RuntimeException si le message n'a pas pu partir. Textes en clair, sans HTML. */
function envoyer_mail(string $nom, string $email, string $sujet, string $message): void
{
    $fichier = __DIR__ . '/config-mail.php';
    $config = array_merge(include __DIR__ . '/config-mail.exemple.php', is_file($fichier) ? include $fichier : []);
    $smtp = is_file($fichier) && ($config['mot_de_passe'] !== '' || $config['utilisateur'] === '');
    $de = $config['utilisateur'] ?: $config['destinataire'];

    // Pas de retour à la ligne dans un en-tête : il permettrait d'en ajouter d'autres (Bcc…)
    $ligne = fn(string $t) => trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', $t));
    $coder = fn(string $t) => implode("\r\n ", array_map(
        fn($bout) => '=?UTF-8?B?' . base64_encode($bout) . '?=',
        mb_str_split($ligne($t), 10)
    ));
    $titre = $coder("[Portfolio] $sujet - $nom");
    $entetes = [
        "From: Portfolio <$de>",
        'Reply-To: ' . $coder($nom) . ' <' . $ligne($email) . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: base64',
    ];
    $corps = chunk_split(base64_encode("Nom : $nom\r\nEmail : $email\r\nSujet : $sujet\r\n\r\n$message\r\n"));

    if ($smtp) {
        $domaine = substr(strrchr($de, '@'), 1);
        array_push($entetes, "To: <{$config['destinataire']}>", "Subject: $titre", 'Date: ' . date('r'),
            'Message-ID: <' . bin2hex(random_bytes(12)) . "@$domaine>");
        envoyer_smtp($config, $de, $domaine, implode("\r\n", $entetes) . "\r\n\r\n" . $corps);
        return;
    }
    // En local, mail() répond « envoyé » alors que rien ne sort de la machine
    $hote = preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    if ($hote === 'localhost' || str_ends_with($hote, '.local') || filter_var(trim($hote, '[]'), FILTER_VALIDATE_IP)) {
        throw new RuntimeException('envoi local non configuré : créer includes/config-mail.php');
    }
    if (!mail($config['destinataire'], $titre, $corps, implode("\r\n", $entetes))) {
        throw new RuntimeException('mail() a échoué');
    }
}

function envoyer_smtp(array $config, string $de, string $domaine, string $contenu): void
{
    $flux = @stream_socket_client($config['serveur'], $code, $erreur, 10);
    if (!$flux) {
        throw new RuntimeException("connexion SMTP impossible : $erreur");
    }
    stream_set_timeout($flux, 15);
    $dire = function (?string $commande, int $attendu, string $etape) use ($flux) {
        if ($commande !== null) {
            fwrite($flux, $commande . "\r\n");
        }
        do {
            $reponse = fgets($flux, 1024);
        } while ($reponse !== false && ($reponse[3] ?? '') === '-');
        if ((int) $reponse !== $attendu) {
            throw new RuntimeException("SMTP, $etape : " . trim((string) $reponse));
        }
    };
    try {
        $dire(null, 220, 'accueil');
        $dire("EHLO $domaine", 250, 'EHLO');
        if ($config['utilisateur'] !== '' && $config['mot_de_passe'] !== '') {
            $dire('AUTH LOGIN', 334, 'identification');
            $dire(base64_encode($config['utilisateur']), 334, 'identification');
            $dire(base64_encode($config['mot_de_passe']), 235, 'identification');
        }
        $dire("MAIL FROM:<$de>", 250, 'expéditeur');
        $dire("RCPT TO:<{$config['destinataire']}>", 250, 'destinataire');
        $dire('DATA', 354, 'contenu');
        $dire($contenu . "\r\n.", 250, 'contenu'); // corps en base64 : aucune ligne ne commence par un point
        fwrite($flux, "QUIT\r\n");
    } finally {
        fclose($flux);
    }
}
