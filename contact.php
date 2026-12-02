<?php
/* Page contact : formulaire qui envoie un e-mail à CONTACT_DESTINATAIRE (inc/config.php).
   Après un envoi réussi, on redirige vers contact.php?envoye=1 :
   recharger la page ne renvoie donc pas le message une deuxième fois. */
require 'inc/evenements.php';
require 'inc/contact.php';

session_start();

// Le sujet peut être pré-rempli par un lien, ex. contact.php?sujet=Devenir%20bénévole
$sujetPropose = mb_substr(trim(preg_replace('/[\r\n]+/', ' ', (string) ($_GET['sujet'] ?? ''))), 0, 150);
$valeurs = ['nom' => '', 'email' => '', 'sujet' => $sujetPropose, 'message' => ''];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$valeurs, $erreurs] = contact_verifier($_POST);
    if (!$erreurs) {
        if (contact_envoyer($valeurs)) {
            header('Location: contact.php?envoye=1', true, 303);
            exit;
        }
        $erreurs['formulaire'] = 'Désolé, le message n’a pas pu partir pour le moment. Merci de réessayer un peu plus tard.';
    }
}

$envoye = isset($_GET['envoye']);
$jeton = contact_preparer();

$titre = 'Contact — La Galerie';
$description = 'Une question, une proposition d’événement, envie de devenir bénévole ? Écrivez à La Galerie.';
require 'partials/head.php';

/** Classe, attributs et message d'erreur d'un champ */
function erreur_champ(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? '<p class="field-error" id="' . $champ . '-erreur">' . e($erreurs[$champ]) . '</p>' : '';
}
function attributs_erreur(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? ' aria-invalid="true" aria-describedby="' . $champ . '-erreur"' : '';
}
?>
<body>

  <?php require 'partials/header.php'; ?>

  <main class="message-page container">
    <div class="message-wrap contact-wrap">
      <section class="message-card paper torn-both">

        <?php if ($envoye): ?>

          <img src="img/enveloppe.svg" alt="" class="message-illustration">
          <p class="tag label-torn">Contact</p>
          <h1 class="title-poster">Message envoyé&nbsp;!</h1>
          <span class="brush" aria-hidden="true"></span>
          <p class="message-text">Merci, votre message est bien parti. Nous vous répondrons dès que possible.</p>
          <a href="index.php" class="btn btn-red label-torn">Retour à l'accueil</a>

        <?php else: ?>

          <img src="img/enveloppe.svg" alt="" class="message-illustration">
          <p class="tag label-torn">Contact</p>
          <h1 class="title-poster">Écrivez-nous</h1>
          <span class="brush" aria-hidden="true"></span>
          <p class="message-text">
            Une question, une proposition d'événement, envie de devenir bénévole&nbsp;?
            Laissez-nous un message, nous vous répondrons par e-mail.
          </p>

          <?php if (isset($erreurs['formulaire'])): ?>
            <p class="form-alert" role="alert"><?= e($erreurs['formulaire']) ?></p>
          <?php endif; ?>

          <form method="post" action="contact.php" class="contact-form">
            <input type="hidden" name="jeton" value="<?= e($jeton) ?>">

            <!-- Piège à robots : invisible pour les humains, ne pas remplir -->
            <div class="field-trap" aria-hidden="true">
              <label>Ne pas remplir <input type="text" name="site_web" tabindex="-1" autocomplete="off"></label>
            </div>

            <div class="field-row">
              <div class="field">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required maxlength="100" autocomplete="name"
                       value="<?= e($valeurs['nom']) ?>"<?= attributs_erreur($erreurs, 'nom') ?>>
                <?= erreur_champ($erreurs, 'nom') ?>
              </div>

              <div class="field">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required maxlength="200" autocomplete="email"
                       value="<?= e($valeurs['email']) ?>"<?= attributs_erreur($erreurs, 'email') ?>>
                <?= erreur_champ($erreurs, 'email') ?>
              </div>
            </div>

            <div class="field">
              <label for="sujet">Sujet <span class="field-optional">(facultatif)</span></label>
              <input type="text" id="sujet" name="sujet" maxlength="150"
                     value="<?= e($valeurs['sujet']) ?>"<?= attributs_erreur($erreurs, 'sujet') ?>>
              <?= erreur_champ($erreurs, 'sujet') ?>
            </div>

            <div class="field">
              <label for="message">Message</label>
              <textarea id="message" name="message" rows="7" required maxlength="<?= CONTACT_LONGUEUR_MAX ?>"<?= attributs_erreur($erreurs, 'message') ?>><?= e($valeurs['message']) ?></textarea>
              <?= erreur_champ($erreurs, 'message') ?>
            </div>

            <p class="field-note">Vos coordonnées servent uniquement à vous répondre.</p>

            <button type="submit" class="btn btn-red label-torn">Envoyer</button>
          </form>

        <?php endif; ?>

      </section>
    </div>
  </main>

  <?php require 'partials/footer.php'; ?>

  <script src="js/main.js"></script>
</body>
</html>
