<?php
require 'inc/evenements.php';

$titre = 'La Galerie — Association socio-culturelle à Genève';
$prochains = evenements_a_venir(3);

require 'partials/head.php';
?>
<body>

  <?php require 'partials/header.php'; ?>

  <main>

    <!-- ========== HERO ========== -->
    <section class="hero">
      <div class="hero-image">
        <img src="img/hero-bar.jpg" alt="Le bar de La Galerie">
      </div>
      <div class="hero-card">
        <p class="tag label-torn">association socio-culturelle</p>
        <h1>
          <span>Un lieu à vivre</span>
          <span class="indent">à boire</span>
          <span class="indent-2">et à partager</span>
        </h1>
        <span class="brush" aria-hidden="true"></span>
        <p class="hero-text">
          La Galerie est une buvette associative et un espace culturel,
          concerts, expositions, rencontres…<br>Bienvenue à toutes et tous&nbsp;!
        </p>
        <a href="association.php" class="btn btn-red label-torn">Découvrir l'association</a>
      </div>
    </section>

    <!-- ========== PROCHAINS RENDEZ-VOUS ========== -->
    <section class="agenda container">
      <div class="section-head">
        <h2 class="title-brush">Prochain rendez-vous</h2>
        <a href="evenements.php" class="link-underline">Voir tout l'agenda</a>
      </div>

      <?php if ($prochains): ?>
        <div class="events">
          <?php foreach ($prochains as $evenement) require 'partials/carte-evenement.php'; ?>
        </div>
      <?php else: ?>
        <p class="events-empty">Pas de rendez-vous annoncé pour le moment… revenez bientôt&nbsp;!</p>
      <?php endif; ?>
    </section>

  </main>

  <?php require 'partials/footer.php'; ?>

  <script src="js/main.js"></script>
</body>
</html>
