<?php
/* Page d'un événement : evenement.php?id=ev-…  (l'identifiant vient de inc/evenements.php)
   Sert surtout à partager un événement : le lien s'affiche avec son titre et son image
   sur Facebook, WhatsApp, etc. Un événement passé ou inconnu affiche la page 404. */
require 'inc/evenements.php';

$evenement = evenement_par_id((string) ($_GET['id'] ?? ''));

if (!$evenement) {
    $titre = 'Événement introuvable — La Galerie';
    $messageIntrouvable = 'Cet événement n’existe pas ou est déjà passé. Jetez un œil à l’agenda pour les prochains rendez-vous !';
    require '404.php';
    exit;
}

$titre = $evenement['titre'] . ' — ' . $evenement['categorie_libelle'] . ' à La Galerie';
$description = quand($evenement) . ($evenement['type'] !== '' ? ' · ' . $evenement['type'] : '') . ' · La Galerie, 13 rue de l’Industrie, Genève';
$image = $evenement['image'];
require 'partials/head.php';
?>
<body>

  <?php require 'partials/header.php'; ?>

  <main class="page container">
    <a href="evenements.php" class="back-link link-underline">‹ Tout l'agenda</a>

    <article class="event-page">
      <div class="event-page-image">
        <img src="<?= e($evenement['image']) ?>" alt="<?= e($evenement['titre']) ?>">
      </div>

      <div class="card-wrap">
        <div class="event-page-card paper torn-both">
          <div class="event-label">
            <span><?= e($evenement['categorie_libelle']) ?></span>
            <img src="<?= e($evenement['icone']) ?>" alt="" class="event-icon">
          </div>

          <time datetime="<?= $evenement['debut']->format('c') ?>"><?= e(quand($evenement)) ?></time>
          <h1><?= e($evenement['titre']) ?></h1>
          <?php if ($evenement['type'] !== ''): ?>
            <p class="event-type"><?= e($evenement['type']) ?></p>
          <?php endif; ?>

          <?php if ($evenement['description'] !== ''): ?>
            <div class="event-description"><?= paragraphes($evenement['description']) ?></div>
          <?php endif; ?>

          <p class="event-place">
            La Galerie — 13 rue de l'Industrie, 1201 Genève<br>
            Trams 14 et 18, arrêt Lyon
          </p>

          <p class="cta-row">
            <a href="evenement-ics.php?id=<?= e($evenement['id']) ?>" class="btn btn-red label-torn" download>Ajouter à mon agenda</a>
          </p>
        </div>
      </div>
    </article>
  </main>

  <?php require 'partials/footer.php'; ?>

  <script src="js/main.js"></script>
</body>
</html>
