# CLAUDE.md

Portfolio de Martin Parizet : site PHP procédural, sans framework, base de données, autoloading ni tests. Contenu, commentaires et interface en français. Le site est volontairement statique : ne pas introduire de BDD ni de framework sans accord.

## Commandes

```bash
npm install                      # installe Tailwind v4 (seule dépendance)
php -S localhost:8000            # serveur local, depuis la racine (ou via XAMPP)

# Compiler le CSS (ajouter --watch pendant le développement)
npx @tailwindcss/cli -i ./assets/css/styles.css -o ./assets/css/outpouts.css
```

- `assets/css/outpouts.css` (orthographe d'origine, à conserver) est généré **et versionné** : ne jamais l'éditer à la main. Le recompiler et le committer dès qu'une classe Tailwind est ajoutée dans un fichier PHP ou JS, sinon elle n'a aucun effet.
- `tailwind.config.js` ne sert qu'à l'IntelliSense. Le thème se configure dans `styles.css` via `@theme`.
- Vérification : pas de tests, donc charger `home`, `projets`, un filtre `&techno=` et une fiche `projet&id=`.

## Architecture

```
index.php            point d'entrée : choisit la page, le titre et le code HTTP, puis affiche le gabarit
send_contact.php     traitement du formulaire (POST)
cv.php               simple redirection vers ?page=cv (ancienne adresse)
projets.csv          données des projets
pages/               une page par fichier : home, projets, projet, cv, 404
includes/            morceaux partagés
projets/<id>/        fiche et médias de chaque projet
assets/              css, js, icônes, documents
```

Pages et fiches sont des fragments, sans `<html>` ni `<head>`. Tout est exécuté depuis `index.php` : chemins et `include` sont **relatifs à la racine**, y compris dans `pages/` et `projets/<id>/`. `$page`, `$id` et `$projects` y sont disponibles.

Ajouter une page : créer `pages/x.php` et ajouter `x` à `$pages` dans `index.php` ; sinon, c'est la 404.

Contact : `includes/formulaire-contact.php` (formulaire), `assets/js/contact.js` (vérification, envoi sans rechargement), `send_contact.php` (réponse JSON, ou redirection sans JavaScript), `includes/envoi-mail.php` (envoi). L'envoi passe par le SMTP d'OVH si `includes/config-mail.php` existe (non versionné, modèle : `config-mail.exemple.php`), sinon par `mail()`. En local sans ce fichier, l'envoi échoue avec un message clair. L'expéditeur doit être une adresse du domaine.

### Fragments partagés par variables globales

Ils n'ont pas de paramètres : il faut définir la variable avant l'`include`.

| Fichier de `includes/` | Variable attendue | Rôle |
|---|---|---|
| `get-projets.php` | aucune | remplit `$projects` depuis `projets.csv` (fait par `index.php`) |
| `projet-preview.php` | `$project` | carte d'un projet, à placer dans un `.project-grid` (2 colonnes dès 1024 px ; seule sur sa ligne, elle prend toute la largeur) |
| `badge-techno.php` | `$nom_techno`, `$isActive` (optionnelle) | badge techno cliquable, lien vers le filtre |
| `galerie.php` | aucune | agrandissement des images des fiches (inclus par `pages/projet.php`) |

`includes/section-technos.php` (inclus par `pages/home.php`) affiche les bulles de la Toolbox avec les helpers de `includes/tech-functions.php`.

## Ajouter un projet

1. Ajouter une ligne **à la fin** de `projets.csv`, sans en-tête : `id,titre,date,lieu,description,type,technos,logo,image`.
   - `id` doit être égal à l'index de la ligne (à partir de 0) : `index.php` cherche `$projects[$id]` par position. Ne pas réordonner ni supprimer de ligne.
   - `image` : capture affichée en haut de la carte (facultative).
   - `type` : `pro`, `etu` ou `perso`. Technos séparées par `&`.
   - Une ligne ne doit pas dépasser 1000 octets (limite passée à `fgetcsv`). Certains champs existants contiennent des retours à la ligne entre guillemets.
2. Créer `projets/<id>/index.php` et `projets/<id>/medias/`, en partant de `projets/4/index.php`, le plus récent. `$project` y est disponible.
3. L'ajouter à la main dans `pages/home.php`, dans la bonne section : les projets y sont appelés par index (`$projects[4]`). La page `projets`, elle, les liste automatiquement.
4. Recompiler le CSS.

Les fiches utilisent PhotoSwipe 5 (via unpkg, dans `includes/galerie.php`) : chaque image est un `<a>` avec `data-pswp-width` et `data-pswp-height`, dans un conteneur `#gallery` ou `#gallery1`.

## Ajouter une techno

Le nom du fichier SVG fait office d'identifiant, casse comprise : la techno `Vue` du CSV correspond à `assets/icons/technos/Vue.svg`.

- `assets/icons/technos/` : crée automatiquement un filtre sur `projets` et une bulle cliquable.
- `assets/icons/techno-autre/{language,outil}/` : bulle non cliquable, sans filtre.

## Style

- Thème sombre. Couleurs redéfinies dans `@theme` : `orange-600` #FF4900, `yellow-400` #FFB822, `stone-700` #3C3C3C, `stone-800` #242424. Accent habituel : dégradé `from-orange-600 to-yellow-400`.
- `.glass-card` : cartes et panneaux en verre, en CSS seul. À préférer à `.liquid-glass` pour les blocs. `.btn-verre` : bouton d'action. `.champ-verre` : champ de formulaire. `.puce` : étiquette techno.
- Parcours de l'accueil : textes et dates dans les tableaux en tête de `includes/section-parcours.php`. Deux colonnes `.parcours-colonne` (expériences en orange, formations en jaune), l'une sous l'autre sous 1024 px. Le tri se fait en CSS (`:has(:checked)`) ; `assets/js/parcours.js` n'ajoute que l'animation.
- `.circle` : halos en arrière-plan, couleur par `text-*` (ex. `text-orange-600/20`). Dégradé sans `filter: blur()`, que Safari iOS affiche mal.
- `.nav-cv` : nav repliée sur la page CV (seule l'icône reste, lien vers l'accueil). Posée par `header.php`, reprise par `navigation.js`.
- `.liquid-glass` : verre flottant (nav). Le CSS (`--bord-verre`) marche partout ; `liquid-glass.js` ajoute la réfraction du bord, sur Chromium seulement.
- `assets/js/navigation.js` : changement de page sans rechargement. Seul `#contenu` (`index.php`) est remplacé, la nav reste en place ; d'un filtre à l'autre, seule `.project-grid` change. Les scripts des pages sont relancés à chaque affichage : ils ne doivent pas dépendre de `DOMContentLoaded` seul, et leurs écouteurs sur `window` ou `document` prennent `{ signal: window.vieDePage?.signal }`. Événement `contenu:change` après chaque changement. Dans la nav, `Contact` (section de l'accueil) devient le lien actif quand cette section est à l'écran.
- `assets/js/mode-leger.js` : retire flou et réfraction (`html.leger`) si l'appareil ne suit pas. Une nouvelle animation coûteuse doit appeler `window.modeLeger?.image(ms)` à chaque image.
- `assets/js/verre-reactif.js` : bords éclairés à l'approche du curseur, et lentille de verre qui va d'un `.liquid-btn` à l'autre dans un conteneur `[data-goutte]` (repos sur `[aria-current]`). Avec `data-glisser` (nav, filtres), la pastille s'attrape à la souris ou au doigt et ouvre le lien où on la lâche ; `data-glisser="pastille"` : au doigt, seul le lien actif s'attrape, le reste laisse défiler la page.
- `assets/js/bulles.js` : bulles de la toolbox (physique, fusion en WebGL, glisser-déposer). Au doigt : appui court ou geste de côté pour attraper, geste vertical pour défiler. Réglages en tête de fichier.
- `assets/js/projets.js` : filtres de `projets`. Le bloc garde toujours sa place dans la page ; une fois dépassé, `.barre-filtres` apparaît et ouvre le même panneau en surimpression. Ne rien retirer du flux au défilement, sinon la page saute.
- `assets/js/scripts.js` : surlignage de la sidebar de `home.php`, selon les `id` des éléments `.section`. Une nouvelle section demande la classe `section`, un `id` et un lien dans la sidebar.
