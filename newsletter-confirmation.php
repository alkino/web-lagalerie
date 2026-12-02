<?php
/* Page de passage après l'inscription à la newsletter.
   Son adresse est à indiquer comme redirection dans le formulaire Infomaniak. */
require 'inc/evenements.php';

$titre = 'Confirmez votre inscription — La Galerie';
$indexer = false;

require 'partials/head.php';
?>
<body>

  <?php require 'partials/header.php'; ?>

  <main class="message-page container">
    <div class="message-wrap">
      <section class="message-card paper torn-both">
        <img src="img/enveloppe.svg" alt="" class="message-illustration">
        <p class="tag label-torn">Newsletter</p>
        <h1 class="title-poster">Encore une dernière chose…</h1>
        <span class="brush" aria-hidden="true"></span>
        <p class="message-text">
          Afin de vérifier que vous êtes bien à l'origine de cette demande,
          merci de consulter votre boîte de réception pour <strong>confirmer votre abonnement</strong>.
        </p>
        <p class="message-hint">
          Rien reçu d'ici quelques minutes&nbsp;? Pensez à jeter un œil dans vos courriers indésirables.
        </p>
        <a href="index.php" class="btn btn-red label-torn">Retour à l'accueil</a>
      </section>
    </div>
  </main>

  <?php require 'partials/footer.php'; ?>

  <script src="js/main.js"></script>
</body>
</html>
