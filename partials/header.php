<?php
/* En-tête commun à toutes les pages : logo + menu.
   Utilisation : <?php require 'partials/header.php'; ?>
   Le lien de la page en cours est souligné (aria-current) automatiquement. */
$menu = [
    'index.php'       => 'Accueil',
    'evenements.php'  => 'Événements',
    'association.php' => "L'association",
    'contact.php'     => 'Contact',
];
$pageCourante = basename($_SERVER['SCRIPT_NAME']);
?>
<!-- ========== EN-TÊTE ========== -->
<header class="site-header">
  <div class="container header-inner">
    <a href="index.php" class="logo" aria-label="La Galerie — accueil">
      <img src="img/logo.svg" alt="" class="logo-icon">
      <span class="logo-text">la<br>galerie</span>
    </a>

    <button class="nav-toggle" aria-expanded="false" aria-controls="main-nav">
      <span class="sr-only">Menu</span>
      <span class="nav-toggle-bar"></span>
    </button>

    <nav id="main-nav" class="main-nav" aria-label="Navigation principale">
      <ul>
        <?php foreach ($menu as $fichier => $libelle): ?>
          <li><a href="<?= $fichier ?>"<?= $fichier === $pageCourante ? ' aria-current="page"' : '' ?>><?= $libelle ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
</header>
