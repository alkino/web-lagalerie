<?php
/* Un lot d'événements de la liste de l'agenda (avec leur description).
   Attend : $lot (liste d'événements)
   Utilisé par evenements.php, à l'affichage de la page et pour chaque lot chargé au défilement.
   data-debut / data-fin permettent au calendrier de retrouver les événements d'un jour. */
$avecDescription = true;
foreach ($lot as $evenement): ?>
  <div class="agenda-item" id="<?= e($evenement['id']) ?>"
       data-debut="<?= $evenement['debut']->format('Y-m-d') ?>"
       data-fin="<?= dernier_jour($evenement)->format('Y-m-d') ?>">
    <?php require __DIR__ . '/carte-evenement.php'; ?>
  </div>
<?php endforeach;
