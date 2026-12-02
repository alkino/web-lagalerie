<?php
/* Page « Mentions légales et confidentialité » (loi fédérale sur la protection des données, nLPD).
   À relire si le site change : nouveau formulaire, statistiques de visite, nouveau service externe… */
require 'inc/evenements.php';

$titre = 'Mentions légales et confidentialité — La Galerie';
$description = 'Qui édite le site de La Galerie et comment sont traitées vos données personnelles.';
require 'partials/head.php';
?>
<body>

  <?php require 'partials/header.php'; ?>

  <main class="page container">

    <header class="page-head">
      <p class="tag label-torn">Mentions légales</p>
      <h1 class="title-poster">Vos données</h1>
      <span class="brush" aria-hidden="true"></span>
      <p class="page-intro">
        En bref&nbsp;: nous collectons le strict nécessaire, nous ne vendons rien à personne,
        et il n'y a ni publicité ni statistiques de visite sur ce site.
      </p>
    </header>

    <section class="page-section prose">
      <h2 class="title-brush">Qui édite ce site</h2>
      <p>
        Association La Galerie<br>
        13 rue de l'Industrie, 1201 Genève, Suisse<br>
        <?= e(CONTACT_DESTINATAIRE) ?> — ou via le <a href="contact.php">formulaire de contact</a>
      </p>
      <p>
        L'association est responsable des données collectées sur ce site.
        Le site et les messageries sont hébergés en Suisse par Infomaniak Network SA, à Genève.
      </p>

      <h2 class="title-brush">Ce que nous collectons</h2>

      <h3>Formulaire de contact</h3>
      <p>
        Votre nom, votre adresse e-mail et votre message nous sont envoyés par e-mail,
        uniquement pour vous répondre. Ils restent dans notre messagerie le temps
        nécessaire au suivi de votre demande, puis sont supprimés.
        Un petit cookie technique (« PHPSESSID ») sert à protéger le formulaire contre les robots&nbsp;;
        il disparaît à la fermeture du navigateur.
      </p>

      <h3>Newsletter</h3>
      <p>
        Votre adresse e-mail est enregistrée chez Infomaniak (service Newsletter) pour vous envoyer
        nos nouvelles. Vous confirmez votre inscription par un e-mail, et pouvez vous désinscrire
        à tout moment grâce au lien présent dans chaque envoi. Une vérification anti-robots
        (Altcha) est faite au moment de l'inscription, sans cookie publicitaire.
      </p>

      <h3>Services externes</h3>
      <p>
        Les polices de caractères sont hébergées sur le site lui-même&nbsp;: aucune donnée n'est
        transmise à Google ou à un autre service lors de l'affichage des pages.
        Seul le formulaire de newsletter fait appel à Infomaniak (voir ci-dessus).
        Les liens vers Facebook et Instagram ne transmettent rien tant que vous ne cliquez pas dessus.
      </p>

      <h2 class="title-brush">Vos droits</h2>
      <p>
        Conformément à la loi fédérale sur la protection des données (nLPD), vous pouvez nous
        demander à tout moment quelles données nous avons sur vous, les faire corriger
        ou supprimer. Il suffit de nous écrire à <?= e(CONTACT_DESTINATAIRE) ?>.
      </p>

      <h2 class="title-brush">Crédits</h2>
      <p>
        Les textes et images des événements appartiennent à leurs auteur·ices.
        <mark class="a-completer">Photos&nbsp;: [crédits]. Site réalisé par [qui ?].</mark>
      </p>
    </section>

  </main>

  <?php require 'partials/footer.php'; ?>

  <script src="js/main.js"></script>
</body>
</html>
