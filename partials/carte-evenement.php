<?php
/* Carte d'un événement.
   Attend : $evenement (voir le format dans inc/evenements.php)
            $avecDescription (facultatif) : true pour afficher le texte de présentation
   Toute la carte mène à la page de l'événement (le lien du titre s'étend sur la carte). */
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
    <h3><a href="evenement.php?id=<?= e($evenement['id']) ?>" class="event-link"><?= e($evenement['titre']) ?></a></h3>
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
