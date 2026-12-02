<?php
/* =========================================================
   La Galerie — réglages du site
   ========================================================= */

// Fuseau horaire utilisé pour afficher les dates
date_default_timezone_set('Europe/Zurich');

// L'agenda est gardé en cache : une modification dans l'agenda apparaît au plus tard après ce délai
const AGENDA_CACHE_MINUTES = 15;

// Jusqu'où on regarde dans le futur (événements répétés compris)
const AGENDA_HORIZON = '+12 months';

// Adresse du lieu, reprise dans les fichiers .ics « Ajouter à mon agenda » (evenement-ics.php)
const LIEU_ADRESSE = 'La Galerie, 13 rue de l\'Industrie, 1201 Genève, Suisse';

// Catégories connues : clé = nom du fichier d'icône dans img/icons/ (minuscules, sans accent),
// valeur = texte affiché dans l'étiquette rouge.
const CATEGORIES = [
    'concert'    => 'Concert',
    'expo'       => 'Expo',
    'conference' => 'Conférence',
    'repas'      => 'Repas',
    'lecture'    => 'Lecture',
    'jeux'       => 'Jeux',
    'comite'     => 'Comité',
];

// Serveur d'envoi Infomaniak (SMTP). L'identifiant et le mot de passe sont dans inc/secrets.php
// (à créer à partir de inc/secrets.exemple.php). Sans ce fichier, les messages sont seulement
// gardés dans cache/messages-non-envoyes/ (pratique en local).
const SMTP_HOTE       = 'mail.infomaniak.com';
// Réglages recommandés par Infomaniak : https://www.infomaniak.com/fr/support/faq/2023
const SMTP_PORT       = 587;
const SMTP_CHIFFREMENT = 'starttls';   // 'starttls' (port 587, recommandé) ou 'ssl' (port 465)
if (is_file(__DIR__ . '/secrets.php')) require_once __DIR__ . '/secrets.php';

// Dossiers (chemins sur le serveur) et adresses (pour le navigateur)
const RACINE            = __DIR__ . '/..';
const DOSSIER_CACHE     = RACINE . '/cache';                 // agenda en cache (protégé par .htaccess)
const DOSSIER_IMAGES    = RACINE . '/img/evenements';        // images déposées à la main
const DOSSIER_KDRIVE    = RACINE . '/img/evenements/kdrive'; // copies des pièces jointes kDrive
const URL_IMAGES        = 'img/evenements';
const URL_KDRIVE        = 'img/evenements/kdrive';
const IMAGE_PAR_DEFAUT  = 'img/evenement-defaut.svg';
