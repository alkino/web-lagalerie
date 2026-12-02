<?php
/* Agenda : calendrier à gauche, liste de toutes les activités à droite.
   La liste se charge par lots de EVENEMENTS_PAR_LOT au fil du défilement (js/agenda.js).

   evenements.php                    → page complète, 1er lot
   evenements.php?page=3             → page complète, lots 1 à 3 (lien « Voir plus » sans JavaScript)
   evenements.php?page=3&fragment=1  → uniquement le lot 3 (demandé par js/agenda.js) ;
                                       l'en-tête « X-Page-Suivante » indique s'il en reste */
require 'inc/evenements.php';

const EVENEMENTS_PAR_LOT = 8;

$tous = evenements_a_venir();
$page = max(1, (int) ($_GET['page'] ?? 1));
$pageSuivante = count($tous) > $page * EVENEMENTS_PAR_LOT ? $page + 1 : null;

// Lot demandé par le JavaScript : on renvoie seulement les cartes
if (isset($_GET['fragment'])) {
    header('X-Page-Suivante: ' . ($pageSuivante ?? ''));
    $lot = array_slice($tous, ($page - 1) * EVENEMENTS_PAR_LOT, EVENEMENTS_PAR_LOT);
    require 'partials/liste-evenements.php';
    exit;
}

$lot = array_slice($tous, 0, $page * EVENEMENTS_PAR_LOT);
$parJour = evenements_par_jour($tous);

$titre = 'Agenda — La Galerie';
$description = 'Concerts, expositions, conférences, repas… tous les prochains rendez-vous de La Galerie à Genève.';
require 'partials/head.php';
?>
<body>

  <?php require 'partials/header.php'; ?>

  <main class="agenda-page container">
    <h1 class="title-poster">Agenda</h1>
    <span class="brush" aria-hidden="true"></span>

    <div class="agenda-layout">

      <aside class="agenda-calendar">
        <?php require 'partials/calendrier.php'; ?>
      </aside>

      <div class="agenda-list">
        <?php if (!$tous): ?>
          <p class="events-empty">Pas de rendez-vous annoncé pour le moment… revenez bientôt&nbsp;!</p>
        <?php endif; ?>

        <div class="events events-list" id="agenda-liste">
          <?php require 'partials/liste-evenements.php'; ?>
        </div>

        <?php if ($pageSuivante): ?>
          <a class="agenda-more link-underline" id="agenda-suite"
             href="evenements.php?page=<?= $pageSuivante ?>" data-page="<?= $pageSuivante ?>">Voir plus</a>
        <?php endif; ?>
      </div>

    </div>
  </main>

  <?php require 'partials/footer.php'; ?>

  <script src="js/main.js"></script>
  <script src="js/agenda.js"></script>
</body>
</html>
