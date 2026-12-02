<?php
/* <head> commun à toutes les pages.
   Avant le require, la page peut définir :
     $titre        titre de l'onglet (obligatoire)
     $description  résumé pour les moteurs de recherche (facultatif)
     $indexer      false pour que la page n'apparaisse pas dans les moteurs de recherche */
$description ??= 'La Galerie est une buvette associative et un espace culturel à Genève : concerts, expositions, rencontres. Bienvenue à toutes et tous !';
$indexer ??= true;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?></title>
  <meta name="description" content="<?= e($description) ?>">
  <?php if (!$indexer): ?>
  <meta name="robots" content="noindex">
  <?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Bebas+Neue&family=Oswald:wght@400;500;600&family=Rye&family=Rubik+Dirt&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
