<?php
// Point d'entrée : choisit la page avant tout affichage, puis l'insère dans le gabarit
session_start();
include 'includes/get-projets.php';

$pages = ['home', 'projets', 'projet', 'cv', '404'];
$page = $_GET['page'] ?? 'home';
$id = $_GET['id'] ?? '';

$existe = in_array($page, $pages, true);
if ($page === 'projet') {
    $existe = is_string($id) && ctype_digit($id) && isset($projects[$id]) && is_file("projets/$id/index.php");
}
if (!$existe) {
    $page = '404';
}
if ($page === '404') {
    http_response_code(404);
}

$titres = ['projets' => 'Mes projets', 'cv' => 'CV', '404' => 'Page non trouvée'];
$titre = $page === 'projet' ? $projects[$id]['title'] : ($titres[$page] ?? '');
$titre = ($titre ? trim(preg_replace('/\s+/', ' ', $titre)) . ' - ' : '') . 'Martin Parizet';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $titre ?></title>
  <link rel="icon" href="assets/icons/Avatar-rounded.svg" type="image/x-icon" />
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&family=Inter:wght@400;700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/outpouts.css" />
</head>

<body class="bg-stone-800 text-gray-300">
  <?php include 'includes/header.php'; ?>
  <!-- Seule partie remplacée par navigation.js quand on change de page -->
  <div id="contenu" tabindex="-1">
    <?php
    include "pages/$page.php";
    if ($page !== 'cv') {
        include 'includes/footer.php';
    }
    ?>
  </div>
</body>

</html>
