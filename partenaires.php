<?php
/* Page « Associations partenaires ». La liste se modifie dans inc/partenaires.php. */
require 'inc/evenements.php';
require 'inc/partenaires.php';

$titre = 'Associations partenaires — La Galerie';
$description = 'Les associations et collectifs avec qui La Galerie organise ses activités à Genève.';
require 'partials/head.php';
?>
<body>

  <?php require 'partials/header.php'; ?>

  <main class="page container">

    <header class="page-head">
      <p class="tag label-torn">Partenaires</p>
      <h1 class="title-poster">On fait ensemble</h1>
      <span class="brush" aria-hidden="true"></span>
      <p class="page-intro">
        La Galerie ne serait pas grand-chose sans les associations et collectifs avec qui elle
        organise concerts, expositions, repas et rencontres. Merci à elles et eux&nbsp;!
      </p>
    </header>

    <section class="page-section">
      <h2 class="title-brush">Nos partenaires</h2>
      <div class="cards">
        <?php foreach (PARTENAIRES as $p): ?>
          <div class="card-wrap">
            <article class="card paper torn-both">
              <div class="partner-logo">
                <?php if ($p['logo'] !== ''): ?>
                  <img src="img/partenaires/<?= e($p['logo']) ?>" alt="Logo <?= e($p['nom']) ?>" loading="lazy">
                <?php else: ?>
                  <span aria-hidden="true"><?= e(mb_strtoupper(mb_substr($p['nom'], 0, 1))) ?></span>
                <?php endif; ?>
              </div>
              <h3><?= e($p['nom']) ?></h3>
              <p><?= e($p['description']) ?></p>
              <?php if ($p['lien'] !== ''): ?>
                <p><a href="<?= e($p['lien']) ?>" class="link-underline dark" rel="noopener">Visiter le site</a></p>
              <?php endif; ?>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="page-section">
      <h2 class="title-brush">Un projet commun&nbsp;?</h2>
      <div class="prose">
        <p>
          Vous êtes une association, un collectif ou un·e artiste et vous aimeriez organiser
          quelque chose à La Galerie&nbsp;: un concert, une exposition, une soirée de soutien, une discussion&nbsp;?
          Écrivez-nous en présentant votre projet, vos dates souhaitées et vos besoins.
        </p>
        <p class="cta-row">
          <a href="contact.php?sujet=Proposition%20de%20projet" class="btn btn-red label-torn">Proposer un projet</a>
          <a href="association.php#charte" class="link-underline">Lire notre charte</a>
        </p>
      </div>
    </section>

  </main>

  <?php require 'partials/footer.php'; ?>

  <script src="js/main.js"></script>
</body>
</html>
