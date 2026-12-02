<?php
/* Page « Espace membre » : devenir membre (adhésion) et documents de l'association.
   Les passages surlignés en jaune (class="a-completer") sont à vérifier ou compléter. */
require 'inc/evenements.php';

$titre = 'Espace membre — La Galerie';
$description = 'Devenez membre de l’association La Galerie à Genève : soutenez le lieu et participez aux décisions.';
require 'partials/head.php';
?>
<body>

  <?php require 'partials/header.php'; ?>

  <main class="page container">

    <header class="page-head">
      <p class="tag label-torn">Espace membre</p>
      <h1 class="title-poster">Devenir membre</h1>
      <span class="brush" aria-hidden="true"></span>
      <p class="page-intro">
        Être membre, c'est soutenir La Galerie et avoir son mot à dire sur ce qu'elle devient.
        Pas besoin d'être bénévole&nbsp;: chaque adhésion aide le lieu à exister.
      </p>
    </header>

    <section class="page-section split">
      <div class="prose">
        <h2 class="title-brush">Pourquoi adhérer</h2>
        <ul>
          <li><strong>Faire vivre le lieu</strong>&nbsp;: les cotisations aident à payer le loyer et le matériel.</li>
          <li><strong>Participer aux décisions</strong>&nbsp;: les membres votent à l'assemblée générale.</li>
          <li><strong>Être au courant</strong>&nbsp;: <mark class="a-completer">invitations aux réunions, informations réservées aux membres…</mark></li>
        </ul>

        <h3>Comment adhérer</h3>
        <ol class="steps">
          <li><div><strong>Passe au bar ou écris-nous</strong>Avec ton nom et ton adresse e-mail.</div></li>
          <li><div><strong>Paie ta cotisation</strong><mark class="a-completer">Sur place, ou par virement (coordonnées ci-contre).</mark></div></li>
          <li><div><strong>Bienvenue&nbsp;!</strong>Tu es membre pour l'année en cours.</div></li>
        </ol>
        <p><a href="contact.php?sujet=Adh%C3%A9sion" class="btn btn-red label-torn">Je veux adhérer</a></p>
      </div>

      <aside class="card-wrap">
        <div class="aside-card paper torn-both">
          <h2 class="title-rye">Cotisation annuelle</h2>
          <p><mark class="a-completer">Normal&nbsp;: [montant] CHF</mark></p>
          <p><mark class="a-completer">Réduit (étudiant·es, sans revenu…)&nbsp;: [montant] CHF</mark></p>
          <p><mark class="a-completer">Soutien&nbsp;: dès [montant] CHF</mark></p>
          <h3 class="title-rye">Par virement</h3>
          <p>
            Association La Galerie<br>
            13 rue de l'Industrie, 1201 Genève<br>
            <mark class="a-completer">IBAN&nbsp;: CH.. .... .... .... .... .</mark><br>
            Communication&nbsp;: «&nbsp;Cotisation + ton nom&nbsp;»
          </p>
        </div>
      </aside>
    </section>

    <section class="page-section">
      <h2 class="title-brush">Documents de l'association</h2>
      <p class="section-lead">Pour les membres et toutes les personnes curieuses de savoir comment fonctionne La Galerie.</p>
      <div class="cards">
        <div class="card-wrap">
          <article class="card paper torn-both">
            <h3>Statuts</h3>
            <p>Les règles de fonctionnement de l'association.</p>
            <p><mark class="a-completer">Lien vers le PDF à ajouter</mark></p>
          </article>
        </div>
        <div class="card-wrap">
          <article class="card paper torn-both">
            <h3>Assemblée générale</h3>
            <p><mark class="a-completer">Prochaine AG&nbsp;: [date]. Les procès-verbaux des AG précédentes sont disponibles sur demande.</mark></p>
          </article>
        </div>
        <div class="card-wrap">
          <article class="card paper torn-both">
            <h3>Charte</h3>
            <p>Les valeurs que partagent membres, bénévoles et public.</p>
            <p><a href="association.php#charte">Lire la charte</a></p>
          </article>
        </div>
      </div>
    </section>

  </main>

  <?php require 'partials/footer.php'; ?>

  <script src="js/main.js"></script>
</body>
</html>
