<?php
/* Page « L'association » : présentation, activités, charte, bénévolat, fonctionnement.
   Les passages surlignés en jaune (class="a-completer") sont à vérifier ou compléter. */
require 'inc/evenements.php';

$titre = "L'association — La Galerie";
$description = 'La Galerie est une association à but non lucratif à Genève : buvette associative, concerts, expositions, repas solidaires. Rejoignez les bénévoles !';
require 'partials/head.php';

$activites = [
    'concert'    => ['Concerts', 'Des groupes d’ici et d’ailleurs, tous les styles, sur une petite scène où l’on est tout près des musicien·nes.'],
    'expo'       => ['Expositions', 'Les murs de La Galerie accueillent des artistes, souvent pour leur première exposition. Vernissage ouvert à toutes et tous.'],
    'conference' => ['Conférences', 'Des rencontres et des discussions sur des sujets de société, pour réfléchir ensemble, verre à la main.'],
    'repas'      => ['Repas solidaire', 'Chaque dimanche midi, on cuisine et on mange ensemble, à prix libre.'],
    'lecture'    => ['Lectures', 'Textes lus à voix haute, contes, poésie : la parole a aussi sa place.'],
    'jeux'       => ['Jeux', 'Des soirées jeux de société pour se rencontrer autrement.'],
];
?>
<body>

  <?php require 'partials/header.php'; ?>

  <main class="page container">

    <header class="page-head">
      <p class="tag label-torn">L'association</p>
      <h1 class="title-poster">Qui sommes-nous&nbsp;?</h1>
      <span class="brush" aria-hidden="true"></span>
      <p class="page-intro">
        La Galerie est une buvette associative et un espace culturel au 13 rue de l'Industrie, à Genève.
        Une association à but non lucratif, portée par ses bénévoles, qui veut offrir un lieu
        <strong>ouvert à tous, accessible et convivial</strong>&nbsp;: pour se retrouver, découvrir des artistes
        et tisser du lien, hors des normes et des institutions.
      </p>
    </header>

    <!-- ========== HISTOIRE ========== -->
    <section class="page-section split">
      <div class="prose">
        <h2 class="title-brush">Notre histoire</h2>
        <p>
          <mark class="a-completer">L'association a été fondée en [année] par [qui ?], avec l'envie de [pourquoi ?].</mark>
          Depuis, La Galerie est devenue un lieu de rendez-vous du quartier, où se croisent
          habitué·es, curieux·ses et artistes.
        </p>
        <p>
          Tout y est fait par des bénévoles&nbsp;: tenir le bar, cuisiner, accueillir les artistes,
          monter les expositions, faire vivre le lieu. Les bénéfices de la buvette servent uniquement
          à financer les activités de l'association.
        </p>
      </div>

      <aside class="card-wrap">
        <div class="aside-card paper torn-both">
          <h2 class="title-rye">Infos pratiques</h2>
          <ul class="practical-list">
            <li>
              <img src="img/icons/horaires.svg" alt="">
              <span>Mardi au samedi&nbsp;: 19h–00h<br>Dimanche repas solidaire&nbsp;: midi</span>
            </li>
            <li>
              <img src="img/icons/adresse.svg" alt="">
              <address>13 rue de l'Industrie<br>1201 Genève<br>
                <a href="https://www.openstreetmap.org/search?query=13%20rue%20de%20l%27Industrie%2C%201201%20Gen%C3%A8ve" class="link-underline dark">Voir sur la carte</a>
              </address>
            </li>
            <li>
              <img src="img/icons/tram.svg" alt="">
              <span>Trams 14 et 18, arrêt Lyon</span>
            </li>
          </ul>
        </div>
      </aside>
    </section>

    <!-- ========== ACTIVITÉS ========== -->
    <section class="page-section">
      <h2 class="title-brush">Ce qu'on y fait</h2>
      <p class="section-lead">Toutes nos activités sont annoncées dans <a href="evenements.php" class="link-underline">l'agenda</a>.</p>
      <div class="cards">
        <?php foreach ($activites as $icone => [$nom, $texte]): ?>
          <div class="card-wrap">
            <article class="card paper torn-both">
              <img src="img/icons/<?= $icone ?>.svg" alt="" class="card-icon">
              <h3><?= e($nom) ?></h3>
              <p><?= e($texte) ?></p>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- ========== CHARTE ========== -->
    <section class="page-section" id="charte">
      <h2 class="title-brush">Notre charte</h2>
      <div class="card-wrap">
        <div class="charter paper torn-both">
          <p class="vibes-title">Good</p>
          <ul>
            <li>Pas de racisme</li>
            <li>Pas de xénophobie</li>
            <li>Pas de sexisme</li>
            <li>Pas de queerphobie</li>
            <li>Pas de capacitisme</li>
            <li>Pas d'âgisme</li>
            <li>Pas de grossophobie</li>
          </ul>
          <p class="vibes-title">Vibes</p>
          <p class="charter-text">
            La Galerie doit être un lieu où chacun·e se sent en sécurité. Si tu es témoin ou victime
            d'un comportement qui ne respecte pas cette charte, parles-en à un·e bénévole&nbsp;:
            on est là pour ça. Les personnes qui ne la respectent pas ne sont pas les bienvenues.
          </p>
        </div>
      </div>
    </section>

    <!-- ========== BÉNÉVOLES ========== -->
    <section class="page-section split" id="benevoles">
      <div class="prose">
        <h2 class="title-brush">Devenir bénévole</h2>
        <p>
          Sans bénévoles, pas de Galerie. Que tu aies une soirée par mois ou plus de temps à offrir,
          que tu aies de l'expérience ou pas du tout, il y a une place pour toi.
          Chez nous, devenir bénévole, c'est devenir membre de l'association&nbsp;: pas de cotisation,
          juste ton temps et ton énergie.
        </p>
        <ol class="steps">
          <li><div><strong>Écris-nous</strong>Dis-nous qui tu es et ce qui te donne envie, via le formulaire de contact.</div></li>
          <li><div><strong>Viens nous rencontrer</strong><mark class="a-completer">On t'invite à [une réunion de bénévoles / un soir au bar] pour faire connaissance.</mark></div></li>
          <li><div><strong>Choisis tes créneaux</strong>Tu t'inscris aux soirées qui te conviennent, à ton rythme.</div></li>
        </ol>
        <p><a href="contact.php?sujet=Devenir%20b%C3%A9n%C3%A9vole" class="btn btn-red label-torn">Je veux être bénévole</a></p>
      </div>

      <aside class="card-wrap">
        <div class="aside-card paper torn-both">
          <h3 class="title-rye">Ce que font les bénévoles</h3>
          <ul class="aside-list">
            <li>Tenir le bar et accueillir le public</li>
            <li>Cuisiner pour le repas du dimanche</li>
            <li>Accueillir les artistes et gérer le son</li>
            <li>Monter et démonter les expositions</li>
            <li>Communication&nbsp;: affiches, réseaux sociaux, newsletter</li>
            <li>Ranger, réparer, bricoler…</li>
          </ul>
        </div>
      </aside>
    </section>

    <!-- ========== FONCTIONNEMENT ========== -->
    <section class="page-section">
      <h2 class="title-brush">Comment ça marche</h2>
      <div class="prose">
        <p>
          La Galerie est une association au sens du Code civil suisse (art. 60 et suivants).
          <mark class="a-completer">Elle est dirigée par un comité de [nombre] personnes, élu chaque année par l'assemblée générale des membres.</mark>
        </p>
        <p>
          Les membres de l'association sont ses bénévoles&nbsp;: il n'y a pas de cotisation, et chaque membre
          vote à l'assemblée générale. Pour nous rejoindre, voir <a href="#benevoles">devenir bénévole</a>&nbsp;;
          les membres trouvent leurs outils dans l'<a href="membre.php">espace membre</a>.
          Et si tu représentes une association ou un collectif,
          découvre nos <a href="partenaires.php">partenaires</a> et propose-nous un projet commun.
        </p>
      </div>
    </section>

  </main>

  <?php require 'partials/footer.php'; ?>

  <script src="js/main.js"></script>
</body>
</html>
