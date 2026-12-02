<?php /* Bas de page commun à toutes les pages : bénévoles / infos pratiques, newsletter, pied de page.
         Utilisation : <?php require 'partials/footer.php'; ?> */ ?>
<!-- ========== BANDE D'INFOS ========== -->
<section class="infos paper torn-both" id="contact">
  <div class="container infos-grid">

    <div class="infos-col volunteers">
      <h2 class="title-rye">La Galerie cherche des bénévoles</h2>
      <p>
        L'association est à but non lucratif, elle est portée par ses bénévoles,
        qui font vivre le lieu et ses buts&nbsp;: un espace culturel ouvert à tous,
        accessible et convivial. Pour du lien social hors des normes et des
        institutions, l'association a besoin de toi&nbsp;!
      </p>
      <a href="association.php#benevoles" class="link-underline dark">En savoir plus</a>
      <img src="img/megaphone.svg" alt="" class="megaphone">
    </div>

    <div class="infos-col practical">
      <ul class="practical-list">
        <li>
          <img src="img/icons/horaires.svg" alt="">
          <span>Mardi au samedi&nbsp;: 19h–00h<br>Dimanche repas solidaire&nbsp;: midi</span>
        </li>
        <li>
          <img src="img/icons/adresse.svg" alt="">
          <address>13 rue de l'Industrie<br>1201 Genève</address>
        </li>
        <li>
          <img src="img/icons/tram.svg" alt="">
          <span>Trams 14 et 18, arrêt Lyon</span>
        </li>
      </ul>

      <div class="follow torn-tag">
        <span>Suivez-nous</span>
        <a href="#" aria-label="Instagram">
          <img src="img/icons/instagram.svg" alt="">
        </a>
        <a href="https://www.facebook.com/assolagalerie" aria-label="Facebook">
          <img src="img/icons/facebook.svg" alt="">
        </a>
      </div>
    </div>

    <div class="infos-col vibes">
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
    </div>

  </div>
</section>

<!-- ========== NEWSLETTER ========== -->
<section class="newsletter container">
  <div class="newsletter-text">
    <h2>Recevez notre newsletter</h2>
    <p>Pour ne rien manquer de nos événements</p>
  </div>
  <!--
    Formulaire Infomaniak Newsletter (webform 27543).
    L'envoi est géré par webform_index.js d'Infomaniak : il s'appuie sur les classes inf-*,
    sur name="inf[1]" / data-inf-meta="1" et sur l'input submit dans .inf-submit → ne pas les renommer.
    Le style d'origine d'Infomaniak a été retiré : l'apparence vient de css/style.css.
  -->
  <form method="post" action="https://newsletter.infomaniak.com/v3/api/1/newsletters/webforms/27543/submit"
        class="inf-form newsletter-form" id="newsletter-form" novalidate>

    <!-- Pièges à robots + identifiants du formulaire : ne pas toucher -->
    <input type="text" name="inf_email_check" autocomplete="off" tabindex="-1" aria-hidden="true" style="display:none">
    <input type="text" name="website" autocomplete="off" tabindex="-1" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;">
    <input type="hidden" name="key" value="eyJpdiI6ImhETWhkckZKaCtlYXhYWjhnSGp6RDk4aFZjT0oxSUNISWpYdGhFY01zd3M9IiwibWFjIjoiNzBkMjVlNDc2MGFmNTUwMmZjYTlkYTE3MWM5NWI1MDA3MDQ1NzdhYWI0MGY5OTBmNjMwN2FhZjM4YzU0NGQ2MyIsInZhbHVlIjoiNm5tVUorcUlka2RmQWNuVmxBbmVoUmpPYzdnRmxFcitQT0pyYlRDaFRHcz0ifQ==">
    <input type="hidden" name="webform_id" value="27543">

    <!-- Affiché par Infomaniak quand l'inscription a réussi -->
    <div class="inf-success" style="display:none" role="status">
      <p>Merci&nbsp;! Un e-mail de confirmation vous a été envoyé, vérifiez votre boîte mail.</p>
    </div>

    <div class="inf-content">
      <div class="inf-input inf-input-text">
        <label for="newsletter-email" class="sr-only">Votre adresse e-mail</label>
        <input type="email" id="newsletter-email" name="inf[1]" data-inf-meta="1" data-inf-error=""
               placeholder="Votre adresse e-mail" autocomplete="email" required>
      </div>
      <div class="inf-submit">
        <input type="submit" class="btn btn-red" value="S'inscrire">
      </div>

      <!-- Anti-robot Altcha : invisible, il apparaît en bulle au moment de l'envoi -->
      <altcha-widget hidelogo hidefooter floating challengeurl="https://newsletter.infomaniak.com/v3/altcha-challenge"></altcha-widget>

      <p class="form-message" role="status" aria-live="polite"></p>
      <p class="inf-rgpd">
        Votre adresse sert uniquement à vous envoyer notre lettre d'information et des nouvelles de nos activités.
        Désinscription possible à tout moment via le lien présent dans chaque e-mail.
      </p>
    </div>

    <script src="https://newsletter.infomaniak.com/v3/static/mcaptcha/altcha.min.js?v=1796162400" type="module"></script>
    <script src="https://newsletter.infomaniak.com/v3/static/mcaptcha/altcha-index.js?v=1796162400" defer></script>
    <script src="https://newsletter.infomaniak.com/v3/static/webform_index.js?v=1796162400"></script>
  </form>
</section>

<!-- ========== PIED DE PAGE ========== -->
<footer class="site-footer">
  <div class="container footer-inner">
    <a href="membre.php">Espace membre</a>
    <a href="partenaires.php">Associations partenaires</a>
    <a href="confidentialite.php">Mentions légales</a>
  </div>
  <p class="copyright">© <?= date('Y') ?> La Galerie — Genève</p>
</footer>
