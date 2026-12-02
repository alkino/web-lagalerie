<?php
/* <head> commun à toutes les pages.
   Avant le require, la page peut définir :
     $titre        titre de l'onglet (obligatoire)
     $description  résumé pour les moteurs de recherche (facultatif)
     $indexer      false pour que la page n'apparaisse pas dans les moteurs de recherche
     $base         adresse de base des liens relatifs (page 404, affichée à n'importe quelle adresse)
     $image        image de partage (Facebook, WhatsApp…), chemin relatif au site */
$description ??= 'La Galerie est une buvette associative et un espace culturel à Genève : concerts, expositions, rencontres. Bienvenue à toutes et tous !';
$indexer ??= true;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php if (isset($base)): ?>
  <base href="<?= e($base) ?>">
  <?php endif; ?>
  <title><?= e($titre) ?></title>
  <meta name="description" content="<?= e($description) ?>">
  <meta property="og:site_name" content="La Galerie">
  <meta property="og:title" content="<?= e($titre) ?>">
  <meta property="og:description" content="<?= e($description) ?>">
  <meta property="og:locale" content="fr_CH">
  <?php if (isset($image)): ?>
  <meta property="og:image" content="<?= e(url_absolue($image)) ?>">
  <?php endif; ?>
  <?php if (!$indexer): ?>
  <meta name="robots" content="noindex">
  <?php endif; ?>
  <link rel="preload" href="fonts/oswald-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="css/polices.css">
  <link rel="stylesheet" href="css/style.css">
</head>
