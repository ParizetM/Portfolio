<?php
// Formulaire de contact : répond en JSON à contact.js, ou redirige vers l'accueil sans JavaScript
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
require 'includes/envoi-mail.php';

$champ = fn(string $nom) => is_string($_POST[$nom] ?? null) ? trim($_POST[$nom]) : '';
$saisie = [];
foreach (['name' => 100, 'email' => 254, 'sujet' => 100, 'sujet_libre' => 100, 'message' => 5000] as $nom => $max) {
    $saisie[$nom] = mb_substr($champ($nom), 0, $max);
}

$erreurs = [];
if ($saisie['name'] === '') {
    $erreurs['name'] = 'Il me faut votre nom.';
}
if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
    $erreurs['email'] = 'Cette adresse e-mail ne semble pas valide.';
}
if ($saisie['message'] === '') {
    $erreurs['message'] = 'Votre message est vide.';
}
$sujet = $saisie['sujet'] ?: 'Contact';
if ($sujet === 'Autre') {
    $sujet = $saisie['sujet_libre'];
    if ($sujet === '') {
        $erreurs['sujet_libre'] = 'Précisez votre sujet.';
    }
}

// Champ invisible pour les humains : rempli, c'est un robot, à qui on ne dit rien
if (!$erreurs && $champ('site') === '') {
    try {
        envoyer_mail($saisie['name'], $saisie['email'], $sujet, $saisie['message']);
    } catch (RuntimeException $e) {
        error_log('Formulaire de contact : ' . $e->getMessage());
        $erreurs['envoi'] = str_contains($e->getMessage(), 'config-mail.php')
            ? 'Message non envoyé : l\'envoi n\'est pas configuré sur cette machine (includes/config-mail.php).'
            : 'Le message n\'est pas parti. Réessayez, ou écrivez-moi directement à parizetm@free.fr.';
    }
}

if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
    http_response_code(isset($erreurs['envoi']) ? 502 : ($erreurs ? 422 : 200));
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => !$erreurs, 'erreurs' => (object) $erreurs], JSON_UNESCAPED_UNICODE);
    exit;
}
$_SESSION['contact'] = ['ok' => !$erreurs, 'erreurs' => $erreurs, 'saisie' => $erreurs ? $saisie : []];
header('Location: index.php#contact');
