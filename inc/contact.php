<?php
/* =========================================================
   Formulaire de contact : vérification et envoi du message

   Protections contre les robots (sans captcha) :
   - un champ piège « site_web », caché aux humains : s'il est rempli, c'est un robot ;
   - un délai minimum entre l'affichage du formulaire et l'envoi ;
   - un jeton de session (un autre site ne peut pas poster à notre place) ;
   - un envoi par minute au maximum pour une même session.
   ========================================================= */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/smtp.php';

const CONTACT_DELAI_MINIMUM   = 3;    // secondes : en dessous, c'est trop rapide pour un humain
const CONTACT_INTERVALLE      = 60;   // secondes entre deux envois
const CONTACT_LONGUEUR_MAX    = 5000; // caractères du message
const DOSSIER_MESSAGES_ECHEC  = DOSSIER_CACHE . '/messages-non-envoyes';

/** Prépare un nouveau formulaire : jeton + heure d'affichage (à appeler à chaque affichage) */
function contact_preparer(): string
{
    $_SESSION['contact_jeton'] ??= bin2hex(random_bytes(16));
    $_SESSION['contact_affiche_a'] = time();
    return $_SESSION['contact_jeton'];
}

/**
 * Vérifie les données envoyées.
 * Renvoie [valeurs nettoyées, erreurs par champ]. Erreur générale : clé « formulaire ».
 */
function contact_verifier(array $donnees): array
{
    $valeurs = [
        'nom'     => trim((string) ($donnees['nom'] ?? '')),
        'email'   => trim((string) ($donnees['email'] ?? '')),
        'sujet'   => trim((string) ($donnees['sujet'] ?? '')),
        'message' => trim((string) ($donnees['message'] ?? '')),
    ];
    $erreurs = [];

    $jetonOk   = hash_equals($_SESSION['contact_jeton'] ?? '', (string) ($donnees['jeton'] ?? ''));
    $tropRapide = time() - ($_SESSION['contact_affiche_a'] ?? 0) < CONTACT_DELAI_MINIMUM;
    $piege     = trim((string) ($donnees['site_web'] ?? '')) !== '';
    if (!$jetonOk || $tropRapide || $piege) {
        $erreurs['formulaire'] = "Le message n'a pas pu être envoyé. Merci de réessayer.";
        return [$valeurs, $erreurs];
    }
    if (time() - ($_SESSION['contact_envoye_a'] ?? 0) < CONTACT_INTERVALLE) {
        $erreurs['formulaire'] = 'Un message vient déjà d’être envoyé. Merci de patienter une minute avant d’en envoyer un autre.';
        return [$valeurs, $erreurs];
    }

    // Champs
    if ($valeurs['nom'] === '') {
        $erreurs['nom'] = 'Merci d’indiquer votre nom.';
    } elseif (mb_strlen($valeurs['nom']) > 100 || preg_match('/[\r\n]/', $valeurs['nom'])) {
        $erreurs['nom'] = 'Ce nom n’est pas valide.';
    }

    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = 'Merci d’indiquer une adresse e-mail valide, pour que nous puissions vous répondre.';
    }

    if (mb_strlen($valeurs['sujet']) > 150 || preg_match('/[\r\n]/', $valeurs['sujet'])) {
        $erreurs['sujet'] = 'Ce sujet n’est pas valide.';
    }

    if ($valeurs['message'] === '') {
        $erreurs['message'] = 'Merci d’écrire votre message.';
    } elseif (mb_strlen($valeurs['message']) > CONTACT_LONGUEUR_MAX) {
        $erreurs['message'] = 'Votre message est trop long (' . CONTACT_LONGUEUR_MAX . ' caractères maximum).';
    }

    return [$valeurs, $erreurs];
}

/**
 * Envoie le message à CONTACT_DESTINATAIRE par le serveur d'envoi Infomaniak (inc/smtp.php).
 *
 * Si l'envoi échoue, le message est gardé dans cache/messages-non-envoyes/ pour ne pas être perdu,
 * et la fonction renvoie false (le visiteur est invité à réessayer).
 * Si le serveur d'envoi n'est pas configuré (pas de inc/secrets.php, par ex. en local),
 * le message est seulement gardé dans ce dossier et la fonction renvoie true.
 */
function contact_envoyer(array $v): bool
{
    $sujet = 'Site La Galerie — ' . ($v['sujet'] !== '' ? $v['sujet'] : 'message de ' . $v['nom']);

    $corps = "Message envoyé depuis le formulaire de contact du site.\n"
           . "Pour répondre, utilisez simplement « Répondre ».\n\n"
           . "Nom    : {$v['nom']}\n"
           . "E-mail : {$v['email']}\n"
           . "Sujet  : " . ($v['sujet'] !== '' ? $v['sujet'] : '—') . "\n"
           . "Date   : " . date('d.m.Y à H:i') . "\n\n"
           . "----------------------------------------\n\n"
           . $v['message'] . "\n";

    if (!smtp_configure()) {
        error_log('La Galerie : serveur d’envoi non configuré (inc/secrets.php), message gardé dans ' . DOSSIER_MESSAGES_ECHEC);
        contact_garder($sujet, $corps);
        $_SESSION['contact_envoye_a'] = time();
        return true;
    }

    try {
        // nom et e-mail ont été vérifiés (pas de retour à la ligne) : pas d'injection d'en-têtes possible
        smtp_envoyer(
            ['adresse' => CONTACT_EXPEDITEUR, 'nom' => 'Site La Galerie'],
            ['adresse' => CONTACT_DESTINATAIRE],
            ['adresse' => $v['email'], 'nom' => $v['nom']],
            $sujet,
            $corps
        );
    } catch (RuntimeException $e) {
        error_log('La Galerie : échec d’envoi du formulaire de contact (' . $e->getMessage() . '), message gardé dans ' . DOSSIER_MESSAGES_ECHEC);
        contact_garder($sujet, $corps);
        return false;
    }

    $_SESSION['contact_envoye_a'] = time();
    return true;
}

/** Garde une copie du message dans cache/messages-non-envoyes/ */
function contact_garder(string $sujet, string $corps): void
{
    if (!is_dir(DOSSIER_MESSAGES_ECHEC)) mkdir(DOSSIER_MESSAGES_ECHEC, 0750, true);
    $fichier = DOSSIER_MESSAGES_ECHEC . '/' . date('Y-m-d_His') . '_' . bin2hex(random_bytes(3)) . '.txt';
    file_put_contents($fichier, "Sujet : $sujet\n\n$corps");
}
