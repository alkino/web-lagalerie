<?php
/* Carte d'un événement.
   Attend : $evenement (voir le format dans inc/evenements.php)
            $avecDescription (facultatif) : true pour afficher le texte de présentation */
$avecDescription ??= false;
?>
<article class="event-card">
  <div class="event-label">
    <span><?= e($evenement['categorie_libelle']) ?></span>
    <img src="<?= e($evenement['icone']) ?>" alt="" class="event-icon">
  </div>
  <img src="<?= e($evenement['image']) ?>" alt="<?= e($evenement['titre']) ?>" loading="lazy">
  <div class="event-body">
    <time datetime="<?= $evenement['debut']->format('c') ?>"><?= e(quand($evenement)) ?></time>
    <h3><?= e($evenement['titre']) ?></h3>
    <?php if ($evenement['type'] !== ''): ?>
      <p><?= e($evenement['type']) ?></p>
    <?php endif; ?>
    <?php if ($avecDescription && $evenement['description'] !== ''): ?>
      <div class="event-description">
        <?= paragraphes($evenement['description']) ?>
      </div>
    <?php endif; ?>
  </div>
</article>
