<?php
/* Page « Espace membre » : la boîte à outils des personnes déjà membres.
   À La Galerie, être membre = être bénévole, et il n'y a pas de cotisation.
   Pour devenir bénévole, c'est la section #benevoles de association.php.

   Cette page est publique (pas de mot de passe) : n'y mettre aucun code, numéro privé
   ou document interne sensible. Les liens vers les outils internes (planning, groupe…)
   peuvent y figurer s'ils demandent eux-mêmes une connexion.
   Les passages surlignés en jaune (class="a-completer") sont à vérifier ou compléter. */
require 'inc/evenements.php';

$titre = 'Espace membre — La Galerie';
$description = 'Planning, infos pratiques et documents pour les bénévoles de La Galerie.';
$indexer = false; // page pratique pour les membres, inutile dans les moteurs de recherche
require 'partials/head.php';
?>
<body>

  <?php require 'partials/header.php'; ?>

  <main class="page container">

    <header class="page-head">
      <p class="tag label-torn">Espace membre</p>
      <h1 class="title-poster">Entre nous</h1>
      <span class="brush" aria-hidden="true"></span>
      <p class="page-intro">
        Tu fais vivre La Galerie&nbsp;: ici, tout ce qu'il te faut pour tes soirées,
        les réunions et le fonctionnement de l'association.
        Pas encore bénévole&nbsp;? <a href="association.php#benevoles">C'est par ici</a>.
      </p>
    </header>

    <!-- ========== CRÉNEAUX ========== -->
    <section class="page-section split">
      <div class="prose">
        <h2 class="title-brush">Tes créneaux</h2>
        <ol class="steps">
          <li><div><strong>Consulte le planning</strong><mark class="a-completer">Les soirées à couvrir sont sur [outil de planning]&nbsp;: lien ci-contre.</mark></div></li>
          <li><div><strong>Inscris-toi</strong>Choisis les soirées qui te conviennent, à ton rythme.</div></li>
          <li><div><strong>Un empêchement&nbsp;?</strong><mark class="a-completer">Préviens le plus tôt possible sur [le groupe des bénévoles] pour trouver quelqu'un.</mark></div></li>
        </ol>
        <p><a href="evenements.php">Voir l'agenda des événements</a></p>
      </div>

      <aside class="card-wrap">
        <div class="aside-card paper torn-both">
          <h2 class="title-rye">Liens utiles</h2>
          <ul class="aside-list">
            <li><mark class="a-completer">Planning des permanences&nbsp;: [lien]</mark></li>
            <li><mark class="a-completer">Groupe des bénévoles&nbsp;: [Signal / WhatsApp…]</mark></li>
            <li><mark class="a-completer">Dossier partagé (kDrive)&nbsp;: [lien]</mark></li>
            <li><mark class="a-completer">Proposer un événement&nbsp;: [formulaire / personne à contacter]</mark></li>
          </ul>
        </div>
      </aside>
    </section>

    <!-- ========== PRATIQUE ========== -->
    <section class="page-section">
      <h2 class="title-brush">Au bar, en pratique</h2>
      <p class="section-lead">Les aide-mémoire pour que chaque soirée se passe bien, même la première.</p>
      <div class="cards">
        <div class="card-wrap">
          <article class="card paper torn-both">
            <h3>Ouverture</h3>
            <p><mark class="a-completer">Clés, lumières, caisse, frigos… [aide-mémoire ou lien vers le PDF]</mark></p>
          </article>
        </div>
        <div class="card-wrap">
          <article class="card paper torn-both">
            <h3>Fermeture</h3>
            <p><mark class="a-completer">Comptage de la caisse, rangement, poubelles… [aide-mémoire]</mark></p>
          </article>
        </div>
        <div class="card-wrap">
          <article class="card paper torn-both">
            <h3>En cas de souci</h3>
            <p><mark class="a-completer">Qui appeler&nbsp;: voir la liste affichée au bar.</mark></p>
            <p>Urgences&nbsp;: 144 (ambulance), 117 (police), 118 (pompiers).</p>
          </article>
        </div>
      </div>
    </section>

    <!-- ========== VIE DE L'ASSOCIATION ========== -->
    <section class="page-section">
      <h2 class="title-brush">La vie de l'association</h2>
      <p class="section-lead">Être membre, c'est aussi décider ensemble de ce que devient La Galerie.</p>
      <div class="cards">
        <div class="card-wrap">
          <article class="card paper torn-both">
            <h3>Réunions de bénévoles</h3>
            <p><mark class="a-completer">[Fréquence, jour, heure]. Ouvertes à tous les membres.</mark></p>
          </article>
        </div>
        <div class="card-wrap">
          <article class="card paper torn-both">
            <h3>Assemblée générale</h3>
            <p><mark class="a-completer">Prochaine AG&nbsp;: [date]. Les procès-verbaux sont disponibles sur demande.</mark></p>
          </article>
        </div>
        <div class="card-wrap">
          <article class="card paper torn-both">
            <h3>Statuts et charte</h3>
            <p><mark class="a-completer">Statuts&nbsp;: lien vers le PDF à ajouter.</mark></p>
            <p><a href="association.php#charte">Lire la charte</a></p>
          </article>
        </div>
      </div>
    </section>

    <section class="page-section prose">
      <p>
        Une question, une idée, envie de changer de rôle&nbsp;?
        <a href="contact.php?sujet=Espace%20membre">Écris-nous</a>, ou parles-en à la prochaine réunion.
      </p>
    </section>

  </main>

  <?php require 'partials/footer.php'; ?>

  <script src="js/main.js"></script>
</body>
</html>
