<?php
/* =========================================================
   Lecture et écriture au format iCalendar (.ics)

   Ce fichier ne connaît rien du site : il transforme le texte d'un .ics
   en une liste d'occurrences datées (événements répétés compris),
   et sait écrire un .ics contenant un événement (voir ics_ecrire, en bas).

   Format .ics en bref : une ligne par propriété, « NOM;PARAMÈTRES:VALEUR ».
     DTSTART;TZID=Europe/Paris:20261218T203000
   Les lignes longues sont coupées : une ligne qui commence par un espace
   est la suite de la précédente.
   ========================================================= */

/**
 * Découpe le texte .ics en événements (VEVENT).
 * Chaque événement est un tableau : NOM => liste de ['params' => [...], 'value' => '...'].
 */
function ics_lire(string $texte): array
{
    $texte = mb_scrub($texte, 'UTF-8');
    $texte = str_replace(["\r\n", "\r"], "\n", $texte);
    $texte = preg_replace("/\n[ \t]/", '', $texte); // recolle les lignes coupées

    $evenements = [];
    $courant = null;   // événement en cours de lecture
    $imbrique = 0;     // profondeur des blocs dans l'événement (ex. alarme VALARM) : on les ignore

    foreach (explode("\n", $texte) as $ligne) {
        if ($ligne === '') continue;

        if ($ligne === 'BEGIN:VEVENT') { $courant = []; $imbrique = 0; continue; }
        if ($courant === null) continue;

        if ($ligne === 'END:VEVENT')        { $evenements[] = $courant; $courant = null; continue; }
        if (str_starts_with($ligne, 'BEGIN:')) { $imbrique++; continue; }
        if (str_starts_with($ligne, 'END:'))   { $imbrique--; continue; }
        if ($imbrique > 0) continue;

        [$nom, $params, $valeur] = ics_decouper_ligne($ligne);
        if ($nom !== '') {
            $courant[$nom][] = ['params' => $params, 'value' => $valeur];
        }
    }
    return $evenements;
}

/** « NOM;CLE=val;CLE2="v:al":VALEUR » → [NOM, [CLE => val, ...], VALEUR] */
function ics_decouper_ligne(string $ligne): array
{
    // le premier « : » hors guillemets sépare l'en-tête de la valeur
    $guillemets = false;
    $pos = null;
    for ($i = 0, $n = strlen($ligne); $i < $n; $i++) {
        if ($ligne[$i] === '"') $guillemets = !$guillemets;
        elseif ($ligne[$i] === ':' && !$guillemets) { $pos = $i; break; }
    }
    if ($pos === null) return ['', [], ''];

    $entete = substr($ligne, 0, $pos);
    $valeur = substr($ligne, $pos + 1);

    $morceaux = str_getcsv($entete, ';', '"', '');
    $nom = strtoupper(array_shift($morceaux));
    $params = [];
    foreach ($morceaux as $morceau) {
        [$cle, $val] = array_pad(explode('=', $morceau, 2), 2, '');
        $params[strtoupper($cle)] = trim($val, '"');
    }
    return [$nom, $params, $valeur];
}

/** Première valeur d'une propriété (ou null) */
function ics_valeur(array $evenement, string $nom): ?string
{
    return $evenement[$nom][0]['value'] ?? null;
}

/** Texte .ics → texte normal (\n = retour à la ligne, \, = virgule…) */
function ics_texte(?string $valeur): string
{
    if ($valeur === null) return '';
    return strtr($valeur, ['\\n' => "\n", '\\N' => "\n", '\\,' => ',', '\\;' => ';', '\\\\' => '\\']);
}

/**
 * Date d'une propriété (DTSTART, DTEND, RECURRENCE-ID…).
 * Renvoie [date, journéeEntière] ou null. Les formats possibles :
 *   20261218            (journée entière)
 *   20261218T193000Z    (heure universelle)
 *   20261218T203000     (+ TZID=Europe/Paris, ou heure locale du site)
 */
function ics_date(array $propriete, DateTimeZone $fuseauSite): ?array
{
    return ics_date_texte($propriete['value'], $propriete['params'], $fuseauSite);
}

function ics_date_texte(string $valeur, array $params, DateTimeZone $fuseauSite): ?array
{
    $valeur = trim($valeur);

    if (($params['VALUE'] ?? '') === 'DATE' || preg_match('/^\d{8}$/', $valeur)) {
        $date = DateTimeImmutable::createFromFormat('!Ymd', $valeur, $fuseauSite);
        return $date ? [$date, true] : null;
    }

    if (str_ends_with($valeur, 'Z')) {
        $date = DateTimeImmutable::createFromFormat('!Ymd\THis\Z', $valeur, new DateTimeZone('UTC'));
        return $date ? [$date->setTimezone($fuseauSite), false] : null;
    }

    $fuseau = $fuseauSite;
    if (!empty($params['TZID'])) {
        try { $fuseau = new DateTimeZone($params['TZID']); } catch (Exception) { /* fuseau inconnu : heure du site */ }
    }
    $date = DateTimeImmutable::createFromFormat('!Ymd\THis', $valeur, $fuseau);
    return $date ? [$date->setTimezone($fuseauSite), false] : null;
}

/**
 * Liste des occurrences entre $debut et $fin, triées par date.
 * Gère les répétitions (RRULE), les dates exclues (EXDATE),
 * les occurrences modifiées (RECURRENCE-ID) et les annulations (STATUS:CANCELLED).
 *
 * Chaque occurrence : ['evenement' => propriétés, 'debut' => date, 'fin' => date, 'journee' => bool]
 */
function ics_occurrences(array $evenements, DateTimeImmutable $debut, DateTimeImmutable $fin): array
{
    $fuseau = $debut->getTimezone();

    // Les occurrences modifiées sont des VEVENT à part, avec le même UID + RECURRENCE-ID
    $modifiees = [];
    $principaux = [];
    foreach ($evenements as $ev) {
        if (isset($ev['RECURRENCE-ID'])) {
            $date = ics_date($ev['RECURRENCE-ID'][0], $fuseau);
            if ($date) $modifiees[ics_valeur($ev, 'UID') . '|' . $date[0]->getTimestamp()] = $ev;
        } else {
            $principaux[] = $ev;
        }
    }

    $resultat = [];
    foreach ($principaux as $ev) {
        $occurrenceBase = ics_dates_evenement($ev, $fuseau);
        if (!$occurrenceBase) continue;
        [$debutEv, $finEv, $journee] = $occurrenceBase;
        $duree = $finEv->getTimestamp() - $debutEv->getTimestamp();

        $regle = ics_valeur($ev, 'RRULE');
        $dates = $regle ? ics_repeter($debutEv, $regle, $fin) : [$debutEv];

        // dates exclues
        $exclues = [];
        foreach ($ev['EXDATE'] ?? [] as $prop) {
            foreach (explode(',', $prop['value']) as $valeur) {
                $d = ics_date_texte($valeur, $prop['params'], $fuseau);
                if ($d) $exclues[$d[0]->getTimestamp()] = true;
            }
        }

        foreach ($dates as $date) {
            if (isset($exclues[$date->getTimestamp()])) continue;

            $occ = ['evenement' => $ev, 'debut' => $date, 'fin' => $date->modify("+$duree seconds"), 'journee' => $journee];

            $cle = ics_valeur($ev, 'UID') . '|' . $date->getTimestamp();
            if (isset($modifiees[$cle])) {
                $modif = ics_dates_evenement($modifiees[$cle], $fuseau);
                if (!$modif) continue;
                $occ = ['evenement' => $modifiees[$cle], 'debut' => $modif[0], 'fin' => $modif[1], 'journee' => $modif[2]];
            }

            if (strtoupper((string) ics_valeur($occ['evenement'], 'STATUS')) === 'CANCELLED') continue;
            if ($occ['fin'] > $debut && $occ['debut'] < $fin) $resultat[] = $occ;
        }
    }

    usort($resultat, fn($a, $b) => $a['debut'] <=> $b['debut']);
    return $resultat;
}

/** [début, fin, journéeEntière] d'un VEVENT, ou null si la date de début est illisible */
function ics_dates_evenement(array $ev, DateTimeZone $fuseau): ?array
{
    if (!isset($ev['DTSTART'])) return null;
    $debut = ics_date($ev['DTSTART'][0], $fuseau);
    if (!$debut) return null;
    [$dateDebut, $journee] = $debut;

    $dateFin = null;
    if (isset($ev['DTEND'])) {
        $dateFin = ics_date($ev['DTEND'][0], $fuseau)[0] ?? null;
    } elseif ($duree = ics_valeur($ev, 'DURATION')) {
        try { $dateFin = $dateDebut->add(new DateInterval(ltrim($duree, '+'))); } catch (Exception) {}
    }
    $dateFin ??= $journee ? $dateDebut->modify('+1 day') : $dateDebut;

    return [$dateDebut, $dateFin, $journee];
}

/**
 * Dates de début d'un événement répété, jusqu'à $limite.
 * Règles gérées (les plus courantes dans un agenda) :
 *   FREQ=DAILY|WEEKLY|MONTHLY|YEARLY, INTERVAL, COUNT, UNTIL,
 *   BYDAY (ex. SU,WE pour l'hebdomadaire ; 1SA = 1er samedi, -1FR = dernier vendredi pour le mensuel),
 *   BYMONTHDAY (mensuel).
 */
function ics_repeter(DateTimeImmutable $debut, string $regle, DateTimeImmutable $limite): array
{
    $r = [];
    foreach (explode(';', $regle) as $morceau) {
        [$cle, $val] = array_pad(explode('=', $morceau, 2), 2, '');
        $r[strtoupper($cle)] = $val;
    }

    $frequence = $r['FREQ'] ?? '';
    $intervalle = max(1, (int) ($r['INTERVAL'] ?? 1));
    $nombreMax = isset($r['COUNT']) ? (int) $r['COUNT'] : null;
    if (isset($r['UNTIL'])) {
        $jusqua = ics_date_texte($r['UNTIL'], [], $debut->getTimezone());
        if ($jusqua) {
            // UNTIL en journée entière = jusqu'à la fin de ce jour
            $finUntil = $jusqua[1] ? $jusqua[0]->setTime(23, 59, 59) : $jusqua[0];
            if ($finUntil < $limite) $limite = $finUntil;
        }
    }
    $heure = [(int) $debut->format('G'), (int) $debut->format('i'), (int) $debut->format('s')];
    $joursCodes = ['MO' => 1, 'TU' => 2, 'WE' => 3, 'TH' => 4, 'FR' => 5, 'SA' => 6, 'SU' => 7];
    $parJour = array_filter(explode(',', $r['BYDAY'] ?? ''));

    $dates = [];
    $compte = 0;
    // Ajoute une date candidate ; renvoie false quand il faut s'arrêter
    $ajouter = function (DateTimeImmutable $d) use (&$dates, &$compte, $debut, $limite, $nombreMax): bool {
        if ($d < $debut) return true;
        if ($d > $limite) return false;
        if ($nombreMax !== null && $compte >= $nombreMax) return false;
        $compte++;
        $dates[] = $d;
        return true;
    };

    for ($periode = 0; $periode < 1000; $periode++) {
        $candidats = [];

        switch ($frequence) {
            case 'DAILY':
                $candidats[] = $debut->modify('+' . ($periode * $intervalle) . ' days');
                break;

            case 'WEEKLY':
                $lundi = $debut->modify('-' . ($debut->format('N') - 1) . ' days')
                               ->modify('+' . ($periode * $intervalle) . ' weeks');
                $jours = $parJour ? array_map(fn($c) => $joursCodes[substr($c, -2)] ?? 0, $parJour) : [(int) $debut->format('N')];
                sort($jours);
                foreach ($jours as $j) {
                    if ($j) $candidats[] = $lundi->modify('+' . ($j - 1) . ' days')->setTime(...$heure);
                }
                break;

            case 'MONTHLY':
                $premier = $debut->modify('first day of this month')->modify('+' . ($periode * $intervalle) . ' months');
                $nbJours = (int) $premier->format('t');
                if ($parJour) {
                    foreach ($parJour as $code) {
                        preg_match('/^([+-]?\d*)([A-Z]{2})$/', $code, $m);
                        $jourSemaine = $joursCodes[$m[2] ?? ''] ?? 0;
                        if (!$jourSemaine) continue;
                        // tous les jours du mois qui tombent ce jour-là
                        $correspondants = [];
                        for ($j = 1; $j <= $nbJours; $j++) {
                            $d = $premier->setDate((int) $premier->format('Y'), (int) $premier->format('n'), $j);
                            if ((int) $d->format('N') === $jourSemaine) $correspondants[] = $d;
                        }
                        $rang = (int) ($m[1] ?? 0);
                        if ($rang > 0) $correspondants = isset($correspondants[$rang - 1]) ? [$correspondants[$rang - 1]] : [];
                        if ($rang < 0) $correspondants = array_slice($correspondants, $rang, 1);
                        $candidats = array_merge($candidats, $correspondants);
                    }
                } else {
                    $joursDuMois = isset($r['BYMONTHDAY']) ? array_map('intval', explode(',', $r['BYMONTHDAY'])) : [(int) $debut->format('j')];
                    foreach ($joursDuMois as $j) {
                        if ($j < 0) $j = $nbJours + $j + 1;
                        if ($j >= 1 && $j <= $nbJours) {
                            $candidats[] = $premier->setDate((int) $premier->format('Y'), (int) $premier->format('n'), $j);
                        }
                    }
                }
                $candidats = array_map(fn($d) => $d->setTime(...$heure), $candidats);
                usort($candidats, fn($a, $b) => $a <=> $b);
                break;

            case 'YEARLY':
                $candidats[] = $debut->modify('+' . ($periode * $intervalle) . ' years');
                break;

            default:
                return [$debut]; // règle non gérée : on garde au moins la première date
        }

        foreach ($candidats as $d) {
            if (!$ajouter($d)) return $dates;
        }
    }
    return $dates;
}

/* ---------------------------------------------------------
   Écriture
   --------------------------------------------------------- */

/**
 * Un .ics contenant un seul événement, à ouvrir dans un agenda (Google, Apple, Outlook, Thunderbird…).
 * $ev : uid, titre, debut, fin (DateTimeImmutable ; fin exclue pour une journée entière),
 *       journee (bool), et facultatifs : description, lieu, url.
 */
function ics_ecrire(array $ev, string $produit): string
{
    $utc = new DateTimeZone('UTC');
    $heure = fn(DateTimeImmutable $d) => $d->setTimezone($utc)->format('Ymd\THis\Z');
    $jour  = fn(DateTimeImmutable $d) => $d->format('Ymd');

    $lignes = [
        'BEGIN:VCALENDAR',
        'VERSION:2.0',
        'PRODID:' . ics_echapper($produit),
        'CALSCALE:GREGORIAN',
        'METHOD:PUBLISH',
        'BEGIN:VEVENT',
        'UID:' . $ev['uid'],
        'DTSTAMP:' . $heure(new DateTimeImmutable()),
    ];
    if ($ev['journee']) {
        $lignes[] = 'DTSTART;VALUE=DATE:' . $jour($ev['debut']);
        $lignes[] = 'DTEND;VALUE=DATE:' . $jour(max($ev['fin'], $ev['debut']->modify('+1 day')));
    } else {
        $lignes[] = 'DTSTART:' . $heure($ev['debut']);
        // sans heure de fin connue, on compte deux heures : un agenda affiche mal un événement de durée nulle
        $lignes[] = 'DTEND:' . $heure($ev['fin'] > $ev['debut'] ? $ev['fin'] : $ev['debut']->modify('+2 hours'));
    }
    $lignes[] = 'SUMMARY:' . ics_echapper($ev['titre']);
    if (($ev['description'] ?? '') !== '') $lignes[] = 'DESCRIPTION:' . ics_echapper($ev['description']);
    if (($ev['lieu'] ?? '') !== '')        $lignes[] = 'LOCATION:' . ics_echapper($ev['lieu']);
    if (($ev['url'] ?? '') !== '')         $lignes[] = 'URL:' . $ev['url'];
    array_push($lignes, 'END:VEVENT', 'END:VCALENDAR');

    return implode("\r\n", array_map('ics_plier', $lignes)) . "\r\n";
}

/** Échappe un texte pour une valeur .ics (\\ ; , et retours à la ligne) */
function ics_echapper(string $texte): string
{
    $texte = str_replace(["\r\n", "\r"], "\n", $texte);
    return strtr($texte, ['\\' => '\\\\', ';' => '\\;', ',' => '\\,', "\n" => '\\n']);
}

/** Coupe une ligne trop longue (75 octets au plus), sans couper un caractère accentué en deux */
function ics_plier(string $ligne): string
{
    $morceaux = [];
    $courant = '';
    $max = 75;
    foreach (mb_str_split($ligne) as $car) {
        if (strlen($courant) + strlen($car) > $max) {
            $morceaux[] = $courant;
            $courant = '';
            $max = 74; // les lignes suivantes commencent par un espace
        }
        $courant .= $car;
    }
    $morceaux[] = $courant;
    return implode("\r\n ", $morceaux);
}
