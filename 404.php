<?php
/* Page « introuvable », affichée par le serveur pour toute adresse qui n'existe pas
   (voir .htaccess pour Infomaniak / Apache, ou « error_page » pour nginx).
   Utilisée aussi par evenement.php quand l'événement demandé n'existe pas ou est passé. */
require_once __DIR__ . '/inc/evenements.php';

http_response_code(404);
$titre ??= 'Page introuvable — La Galerie';
$messageIntrouvable ??= 'Cette page n’existe pas, ou plus. Peut-être un lien mal recopié, ou une page qui a déménagé.';
$indexer = false;
// les liens relatifs (css/, img/…) doivent partir de la racine du site, quelle que soit l'adresse demandée
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
require __DIR__ . '/partials/head.php';
?>
<body>

  <?php require __DIR__ . '/partials/header.php'; ?>

  <main class="message-page container">
    <div class="message-wrap">
      <section class="message-card paper torn-both">
        <p class="tag label-torn">Erreur 404</p>
        <h1 class="title-poster">Perdu&nbsp;?</h1>
        <span class="brush" aria-hidden="true"></span>
        <p class="message-text"><?= e($messageIntrouvable) ?></p>
        <p class="message-hint">Le bar, lui, est toujours au 13 rue de l'Industrie.</p>
        <p class="cta-row">
          <a href="index.php" class="btn btn-red label-torn">Retour à l'accueil</a>
          <a href="evenements.php" class="link-underline dark">Voir l'agenda</a>
        </p>
      </section>
    </div>
  </main>

  <?php require __DIR__ . '/partials/footer.php'; ?>

  <script src="js/main.js"></script>
</body>
</html>
