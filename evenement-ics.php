<?php
/* Fichier .ics d'un événement : evenement-ics.php?id=ev-…
   Le bouton « Ajouter à mon agenda » y mène : le navigateur télécharge le fichier,
   que le téléphone ou l'ordinateur propose d'ajouter à son agenda.
   Un événement passé ou inconnu affiche la page 404. */
require 'inc/evenements.php';

$evenement = evenement_par_id((string) ($_GET['id'] ?? ''));

if (!$evenement) {
    $titre = 'Événement introuvable — La Galerie';
    $messageIntrouvable = 'Cet événement n’existe pas ou est déjà passé. Jetez un œil à l’agenda pour les prochains rendez-vous !';
    require '404.php';
    exit;
}

$page = url_absolue('evenement.php?id=' . $evenement['id']);
$description = trim(
    ($evenement['type'] !== '' ? $evenement['type'] . "\n\n" : '')
    . ($evenement['description'] !== '' ? $evenement['description'] . "\n\n" : '')
    . $page
);

$ics = ics_ecrire([
    // identifiant stable : réimporter le fichier met l'événement à jour au lieu de le dupliquer
    'uid'         => $evenement['id'] . '@assolagalerie.org',
    'titre'       => $evenement['titre'] . ' — La Galerie',
    'debut'       => $evenement['debut'],
    'fin'         => $evenement['fin'],
    'journee'     => $evenement['journee'],
    'description' => $description,
    'lieu'        => LIEU_ADRESSE,
    'url'         => $page,
], '-//La Galerie//Site web//FR');

// nom du fichier : date et titre sans accents, ex. 2026-12-18-concert-de-noel.ics
$nom = $evenement['debut']->format('Y-m-d') . '-' . substr(cle_categorie($evenement['titre']), 0, 50);

header('Content-Type: text/calendar; charset=utf-8');
header('Content-Disposition: attachment; filename="' . rtrim($nom, '-') . '.ics"');
header('Cache-Control: no-cache');
echo $ics;
