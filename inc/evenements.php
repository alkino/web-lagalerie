<?php
/* =========================================================
   Événements du site

   Point d'entrée : evenements_a_venir().
   Les pages ne savent pas d'où viennent les événements : aujourd'hui
   l'agenda Infomaniak, demain peut-être une base de données. Il suffira
   alors de réécrire evenements_a_venir() en gardant le même format.

   Format d'un événement (tableau) :
     id                                (identifiant unique de l'occurrence, ex. « ev-3f2a9c01b7 »)
     titre, type, description          (textes)
     categorie, categorie_libelle, icone
     debut, fin (DateTimeImmutable), journee (bool : journée entière)
     image (adresse de l'image)
   ========================================================= */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/ics.php';

/** Événements pas encore terminés, du plus proche au plus lointain. $nombre = null : tous. */
function evenements_a_venir(?int $nombre = null): array
{
    $ics = agenda_ics();
    if ($ics === null) return [];

    $maintenant = new DateTimeImmutable();
    $occurrences = ics_occurrences(ics_lire($ics), $maintenant, $maintenant->modify(AGENDA_HORIZON));
    if ($nombre !== null) $occurrences = array_slice($occurrences, 0, $nombre);

    return array_map('evenement_depuis_agenda', $occurrences);
}

/** Transforme une occurrence de l'agenda en événement du site */
function evenement_depuis_agenda(array $occ): array
{
    $ev = $occ['evenement'];
    $infos = lire_description(ics_texte(ics_valeur($ev, 'DESCRIPTION')));

    // Catégorie : connue → libellé et icône officiels ; inconnue → texte tel quel + étoile
    $cle = cle_categorie($infos['categorie'] ?? '');
    if (isset(CATEGORIES[$cle])) {
        $libelle = CATEGORIES[$cle];
        $icone = "img/icons/$cle.svg";
    } else {
        $libelle = $infos['categorie'] ?? 'Événement';
        $icone = 'img/icons/evenement.svg';
    }

    return [
        'id'                => 'ev-' . substr(sha1(ics_valeur($ev, 'UID') . '|' . $occ['debut']->getTimestamp()), 0, 10),
        'titre'             => trim(ics_texte(ics_valeur($ev, 'SUMMARY'))),
        'type'              => $infos['type'] ?? '',
        'description'       => $infos['texte'],
        'categorie'         => $cle,
        'categorie_libelle' => $libelle,
        'icone'             => $icone,
        'debut'             => $occ['debut'],
        'fin'               => $occ['fin'],
        'journee'           => $occ['journee'],
        'image'             => image_evenement($infos['image'] ?? null, $ev),
    ];
}

/* ---------------------------------------------------------
   Agenda en cache
   --------------------------------------------------------- */

/**
 * Contenu du .ics. Téléchargé au plus toutes les AGENDA_CACHE_MINUTES.
 * Si Infomaniak ne répond pas, on garde la dernière version connue.
 */
function agenda_ics(): ?string
{
    $fichier = DOSSIER_CACHE . '/agenda.ics';
    $enCache = is_file($fichier) ? file_get_contents($fichier) : null;

    if ($enCache !== null && time() - filemtime($fichier) < AGENDA_CACHE_MINUTES * 60) {
        return $enCache;
    }

    [$contenu, $type] = telecharger(AGENDA_ICS_URL);
    if ($contenu !== null && str_starts_with(ltrim($contenu), 'BEGIN:VCALENDAR')) {
        ecrire_fichier($fichier, $contenu);
        return $contenu;
    }

    error_log('La Galerie : agenda Infomaniak injoignable, utilisation du cache');
    if ($enCache !== null) touch($fichier); // évite de réessayer à chaque visite
    return $enCache;
}

/* ---------------------------------------------------------
   Étiquettes dans la description
   --------------------------------------------------------- */

/**
 * Sépare les étiquettes (Catégorie, Type, Image) du texte libre.
 *   Catégorie : Concert
 *   Type : Psycho Tango Rocky
 *
 *   Texte libre…
 * Renvoie ['categorie' => …, 'type' => …, 'image' => …, 'texte' => …] (étiquettes absentes = non définies).
 */
function lire_description(string $description): array
{
    // retire le bloc ajouté par Infomaniak (« Merci de ne pas modifier cette partie… Pièce jointe… »)
    $description = preg_replace('#/\*-{3,}\*/.*?/\*-{3,}\*/#s', '', $description);

    $etiquettes = ['categorie' => 'categorie', 'type' => 'type', 'image' => 'image'];
    $infos = [];
    $lignes = preg_split('/\R/u', trim($description));

    $i = 0;
    for (; $i < count($lignes); $i++) {
        $ligne = trim($lignes[$i]);
        if ($ligne === '') {
            if ($infos) { $i++; break; } // ligne vide après les étiquettes : le texte commence
            continue;
        }
        if (!preg_match('/^([^:]{2,20}):(.*)$/u', $ligne, $m)) break;
        $cle = sans_accents(mb_strtolower(trim($m[1])));
        if (!isset($etiquettes[$cle])) break;
        $valeur = trim($m[2]);
        if ($valeur !== '') $infos[$etiquettes[$cle]] = $valeur;
    }

    $infos['texte'] = trim(implode("\n", array_slice($lignes, $i)));
    return $infos;
}

/** « Conférence » → « conference » (nom de fichier d'icône) */
function cle_categorie(string $categorie): string
{
    $cle = sans_accents(mb_strtolower(trim($categorie)));
    return trim(preg_replace('/[^a-z0-9]+/', '-', $cle), '-');
}

function sans_accents(string $texte): string
{
    return strtr($texte, [
        'à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'î' => 'i', 'ï' => 'i', 'í' => 'i', 'ô' => 'o', 'ö' => 'o', 'ó' => 'o', 'ù' => 'u', 'û' => 'u',
        'ü' => 'u', 'ú' => 'u', 'ç' => 'c', 'ñ' => 'n', 'œ' => 'oe', 'æ' => 'ae',
    ]);
}

/* ---------------------------------------------------------
   Images
   --------------------------------------------------------- */

/**
 * Adresse de l'image d'un événement, dans cet ordre :
 *  1. « Image : fichier.jpg » si ce fichier existe dans img/evenements/
 *  2. la pièce jointe kDrive de l'agenda (copiée une fois dans img/evenements/kdrive/)
 *  3. l'image par défaut
 */
function image_evenement(?string $nomFichier, array $ev): string
{
    if ($nomFichier) {
        $nomFichier = basename($nomFichier); // pas de « ../ » : on reste dans le dossier
        if (preg_match('/\.(jpe?g|png|webp|gif)$/i', $nomFichier) && is_file(DOSSIER_IMAGES . "/$nomFichier")) {
            return URL_IMAGES . '/' . rawurlencode($nomFichier);
        }
    }

    foreach (array_merge($ev['X-INFOMANIAK-ATTACH'] ?? [], $ev['ATTACH'] ?? []) as $pieceJointe) {
        $typeFichier = $pieceJointe['params']['FMTTYPE'] ?? '';
        if ($typeFichier !== '' && !str_starts_with($typeFichier, 'image/')) continue;
        $image = copier_image_kdrive(trim($pieceJointe['value']));
        if ($image) return $image;
    }

    return IMAGE_PAR_DEFAUT;
}

/**
 * Copie sur le site l'image d'un lien de partage kDrive et renvoie son adresse locale.
 */
function copier_image_kdrive(string $lien): ?string
{
    if (!preg_match('#^https://kdrive\.infomaniak\.com/app/share/\d+/[0-9a-f-]{36}#i', $lien)) return null;

    $nom = 'kdrive-' . substr(sha1($lien), 0, 16);

    // déjà copiée ?
    foreach (glob(DOSSIER_KDRIVE . "/$nom.*") as $fichier) {
        if (str_ends_with($fichier, '.echec')) {
            if (time() - filemtime($fichier) < 3600) return null; // échec récent : on réessaiera dans une heure
            continue;
        }
        return URL_KDRIVE . '/' . basename($fichier);
    }

    $echec = DOSSIER_KDRIVE . "/$nom.echec";
    $adresseFinale = adresse_apres_redirection($lien);
    if (!$adresseFinale || !preg_match('#/app/share/(\d+)/([0-9a-f-]{36})/preview/\w+/(\d+)#i', $adresseFinale, $m)) {
        ecrire_fichier($echec, $lien);
        return null;
    }

    [$contenu, $type] = telecharger("https://kdrive.infomaniak.com/2/app/$m[1]/share/$m[2]/files/$m[3]/download");
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $extension = $extensions[strtolower(trim(explode(';', (string) $type)[0]))] ?? null;
    if ($contenu === null || $extension === null) {
        ecrire_fichier($echec, $lien);
        return null;
    }

    ecrire_fichier(DOSSIER_KDRIVE . "/$nom.$extension", $contenu);
    if (is_file($echec)) unlink($echec);
    return URL_KDRIVE . "/$nom.$extension";
}

/* ---------------------------------------------------------
   Dates en français
   --------------------------------------------------------- */

const JOURS = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
const MOIS  = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août',
               'septembre', 'octobre', 'novembre', 'décembre'];

/** « jeudi 18 décembre » (+ l'année si ce n'est pas l'année en cours) */
function date_fr(DateTimeImmutable $d): string
{
    $texte = JOURS[(int) $d->format('w')] . ' ' . $d->format('j') . ' ' . MOIS[(int) $d->format('n')];
    if ($d->format('Y') !== date('Y')) $texte .= ' ' . $d->format('Y');
    return $texte;
}

/** « 20h30 » */
function heure_fr(DateTimeImmutable $d): string
{
    return $d->format('G\hi');
}

/** « décembre 2026 » */
function mois_fr(DateTimeImmutable $d): string
{
    return MOIS[(int) $d->format('n')] . ' ' . $d->format('Y');
}

/**
 * Dernier jour d'un événement : le jour de début, sauf pour un événement sur plusieurs jours
 * (journées entières, ou 24 h et plus). Une soirée qui finit après minuit reste sur son jour.
 */
function dernier_jour(array $e): DateTimeImmutable
{
    if ($e['journee']) {
        $dernier = $e['fin']->modify('-1 day');
        return $dernier > $e['debut'] ? $dernier : $e['debut'];
    }
    return $e['fin']->getTimestamp() - $e['debut']->getTimestamp() >= 24 * 3600 ? $e['fin'] : $e['debut'];
}

/**
 * Quand a lieu l'événement, en clair :
 *   « Jeudi 18 décembre — 20h30 », « Samedi 20 décembre » (journée entière),
 *   « Du vendredi 19 décembre au samedi 10 janvier » (sur plusieurs jours, ex. une expo)
 */
function quand(array $e): string
{
    $dernier = dernier_jour($e);
    if ($dernier->format('Y-m-d') !== $e['debut']->format('Y-m-d')) {
        return 'Du ' . date_fr($e['debut']) . ' au ' . date_fr($dernier);
    }
    $texte = ucfirst(date_fr($e['debut']));
    return $e['journee'] ? $texte : $texte . ' — ' . heure_fr($e['debut']);
}

/* ---------------------------------------------------------
   Calendrier (page agenda)
   --------------------------------------------------------- */

/** Événements rangés par jour : ['2026-12-18' => [événement, …], …] (un événement sur plusieurs jours apparaît chaque jour) */
function evenements_par_jour(array $evenements): array
{
    $jours = [];
    foreach ($evenements as $e) {
        $dernier = dernier_jour($e)->format('Y-m-d');
        for ($jour = $e['debut']->setTime(0, 0); $jour->format('Y-m-d') <= $dernier; $jour = $jour->modify('+1 day')) {
            $jours[$jour->format('Y-m-d')][] = $e;
        }
    }
    return $jours;
}

/**
 * Grille d'un mois, semaine par semaine, du lundi au dimanche.
 * Renvoie une liste de semaines ; chaque case est une date, ou null hors du mois.
 */
function semaines_du_mois(DateTimeImmutable $premierDuMois): array
{
    $cases = array_fill(0, (int) $premierDuMois->format('N') - 1, null); // cases vides avant le 1er
    $nbJours = (int) $premierDuMois->format('t');
    for ($j = 0; $j < $nbJours; $j++) {
        $cases[] = $premierDuMois->modify("+$j days");
    }
    while (count($cases) % 7) $cases[] = null;                          // cases vides après le dernier jour
    return array_chunk($cases, 7);
}

/** Catégories distinctes d'une journée (une icône par catégorie, même s'il y a deux concerts) */
function categories_du_jour(array $evenementsDuJour): array
{
    $categories = [];
    foreach ($evenementsDuJour as $e) {
        $categories[$e['icone']] ??= $e['categorie_libelle'];
    }
    return $categories; // [icône => libellé]
}

/* ---------------------------------------------------------
   Outils
   --------------------------------------------------------- */

/** Échappe un texte pour l'afficher dans le HTML */
function e(?string $texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

/** Adresse complète d'un fichier du site (pour les aperçus de partage), ex. img/a.jpg → https://site/img/a.jpg */
function url_absolue(string $chemin): string
{
    if (preg_match('#^https?://#', $chemin)) return $chemin;
    $https = ($_SERVER['HTTPS'] ?? '') !== '' && $_SERVER['HTTPS'] !== 'off';
    $dossier = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/\\');
    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $dossier . '/' . ltrim($chemin, '/');
}

/** Un événement à venir d'après son identifiant (voir 'id'), ou null s'il n'existe pas ou est passé */
function evenement_par_id(string $id): ?array
{
    foreach (evenements_a_venir() as $e) {
        if ($e['id'] === $id) return $e;
    }
    return null;
}

/** Texte sur plusieurs lignes → paragraphes HTML (échappés) */
function paragraphes(string $texte): string
{
    $html = '';
    foreach (preg_split('/\n\s*\n/', trim($texte)) as $paragraphe) {
        if (trim($paragraphe) !== '') $html .= '<p>' . nl2br(e(trim($paragraphe))) . "</p>\n";
    }
    return $html;
}

/** Télécharge une adresse : [contenu, type] ou [null, null] en cas d'échec */
function telecharger(string $adresse): array
{
    $ch = curl_init($adresse);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 5,
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_USERAGENT      => 'LaGalerie-site',
    ]);
    $contenu = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $type = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    return ($contenu !== false && $code === 200) ? [$contenu, $type] : [null, null];
}

/** Adresse finale après les redirections (sans garder le contenu) */
function adresse_apres_redirection(string $adresse): ?string
{
    $ch = curl_init($adresse);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 5,
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_USERAGENT      => 'LaGalerie-site',
    ]);
    $ok = curl_exec($ch) !== false && curl_getinfo($ch, CURLINFO_HTTP_CODE) === 200;
    return $ok ? curl_getinfo($ch, CURLINFO_EFFECTIVE_URL) : null;
}

/** Écrit un fichier sans risquer qu'un visiteur lise un fichier à moitié écrit */
function ecrire_fichier(string $fichier, string $contenu): void
{
    if (!is_dir(dirname($fichier))) mkdir(dirname($fichier), 0755, true);
    $temporaire = $fichier . '.tmp' . getmypid();
    file_put_contents($temporaire, $contenu);
    rename($temporaire, $fichier);
}
