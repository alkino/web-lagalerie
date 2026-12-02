<?php
/* =========================================================
   Envoi d'un e-mail texte par un serveur SMTP (ici Infomaniak), sans bibliothèque externe.
   Réglages : SMTP_HOTE, SMTP_PORT, SMTP_CHIFFREMENT (config.php),
              SMTP_UTILISATEUR, SMTP_MOT_DE_PASSE (secrets.php).
   En cas de problème, smtp_envoyer() lève une exception qui explique ce qui a échoué.
   ========================================================= */

require_once __DIR__ . '/config.php';

const SMTP_DELAI = 15; // secondes d'attente maximum pour le serveur

/** Le serveur d'envoi est-il configuré (secrets.php présent et rempli) ? */
function smtp_configure(): bool
{
    return defined('SMTP_UTILISATEUR') && defined('SMTP_MOT_DE_PASSE') && SMTP_MOT_DE_PASSE !== '';
}

/**
 * Envoie un message texte (UTF-8).
 * $de / $a / $repondreA : ['adresse' => '…', 'nom' => '…'] (nom facultatif)
 */
function smtp_envoyer(array $de, array $a, ?array $repondreA, string $sujet, string $corps): void
{
    $prefixe = SMTP_CHIFFREMENT === 'ssl' ? 'ssl://' : 'tcp://';
    $connexion = @stream_socket_client($prefixe . SMTP_HOTE . ':' . SMTP_PORT, $code, $erreur, SMTP_DELAI);
    if (!$connexion) {
        throw new RuntimeException("connexion à " . SMTP_HOTE . ':' . SMTP_PORT . " impossible : $erreur");
    }
    stream_set_timeout($connexion, SMTP_DELAI);

    try {
        smtp_attendre($connexion, 220);
        $hote = gethostname() ?: 'localhost';
        smtp_commande($connexion, "EHLO $hote", 250);

        if (SMTP_CHIFFREMENT === 'starttls') {
            smtp_commande($connexion, 'STARTTLS', 220);
            if (!stream_socket_enable_crypto($connexion, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new RuntimeException('chiffrement STARTTLS impossible');
            }
            smtp_commande($connexion, "EHLO $hote", 250);
        }

        smtp_commande($connexion, 'AUTH LOGIN', 334);
        smtp_commande($connexion, base64_encode(SMTP_UTILISATEUR), 334);
        smtp_commande($connexion, base64_encode(SMTP_MOT_DE_PASSE), 235, 'identifiant ou mot de passe refusé');

        smtp_commande($connexion, 'MAIL FROM:<' . $de['adresse'] . '>', 250);
        smtp_commande($connexion, 'RCPT TO:<' . $a['adresse'] . '>', [250, 251]);
        smtp_commande($connexion, 'DATA', 354);

        $message = smtp_construire($de, $a, $repondreA, $sujet, $corps);
        // une ligne qui commence par « . » doit être doublée (sinon elle terminerait le message)
        $message = preg_replace('/^\./m', '..', $message);
        smtp_commande($connexion, $message . "\r\n.", 250);

        smtp_commande($connexion, 'QUIT', 221);
    } finally {
        fclose($connexion);
    }
}

/** Fabrique les en-têtes et le corps du message */
function smtp_construire(array $de, array $a, ?array $repondreA, string $sujet, string $corps): string
{
    $adresse = fn(array $p) => isset($p['nom']) && $p['nom'] !== ''
        ? mb_encode_mimeheader($p['nom'], 'UTF-8') . ' <' . $p['adresse'] . '>'
        : '<' . $p['adresse'] . '>';
    $domaine = substr(strrchr($de['adresse'], '@'), 1);

    $entetes = [
        'Date: ' . date('r'),
        'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $domaine . '>',
        'From: ' . $adresse($de),
        'To: ' . $adresse($a),
    ];
    if ($repondreA) $entetes[] = 'Reply-To: ' . $adresse($repondreA);
    $entetes[] = 'Subject: ' . mb_encode_mimeheader($sujet, 'UTF-8');
    $entetes[] = 'MIME-Version: 1.0';
    $entetes[] = 'Content-Type: text/plain; charset=UTF-8';
    $entetes[] = 'Content-Transfer-Encoding: quoted-printable';

    $corps = str_replace(["\r\n", "\r"], "\n", $corps);
    $corps = quoted_printable_encode(str_replace("\n", "\r\n", $corps));

    return implode("\r\n", $entetes) . "\r\n\r\n" . $corps;
}

/** Envoie une ligne et vérifie le code de réponse */
function smtp_commande($connexion, string $ligne, int|array $attendu, ?string $explication = null): string
{
    fwrite($connexion, $ligne . "\r\n");
    return smtp_attendre($connexion, $attendu, $explication);
}

/** Lit la réponse du serveur (éventuellement sur plusieurs lignes « 250-… ») */
function smtp_attendre($connexion, int|array $attendu, ?string $explication = null): string
{
    $reponse = '';
    while (($ligne = fgets($connexion, 1024)) !== false) {
        $reponse .= $ligne;
        if (strlen($ligne) < 4 || $ligne[3] === ' ') break; // dernière ligne de la réponse
    }
    $code = (int) substr($reponse, 0, 3);
    if (!in_array($code, (array) $attendu, true)) {
        $detail = $reponse === '' ? 'pas de réponse du serveur' : trim($reponse);
        throw new RuntimeException(($explication ? "$explication — " : '') . $detail);
    }
    return $reponse;
}
