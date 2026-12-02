<?php
/* Identifiants secrets du site.
   Copier ce fichier en « inc/secrets.php » (sur le serveur) et remplir les valeurs.
   Ne pas partager inc/secrets.php : il contient un mot de passe.
   (Le dossier inc/ est déjà inaccessible depuis le navigateur.) */

// - SMTP_UTILISATEUR  : l'adresse complète de la boîte ;
// - SMTP_MOT_DE_PASSE : un « mot de passe d'appareil » créé pour cette adresse
const SMTP_UTILISATEUR  = '[MAIL]';
const SMTP_MOT_DE_PASSE = '[MDP]';
// Lien public (.ics) de l'agenda
const AGENDA_ICS_URL = '[LIEN VERS ICS]';
// Formulaire de contact (contact.php)
const CONTACT_DESTINATAIRE = '[MAIL]';   // qui reçoit les messages
// Adresse d'envoi.
// La réponse (« Répondre ») part directement vers le visiteur.
const CONTACT_EXPEDITEUR   = '[MAIL]';
