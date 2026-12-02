<?php
/* Calendrier de la page agenda : un mois affiché à la fois (les flèches sont gérées par js/agenda.js).
   Attend : $parJour (voir evenements_par_jour()) */

$aujourdhui = (new DateTimeImmutable())->format('Y-m-d');
$premierMois = new DateTimeImmutable('first day of this month 00:00');
$dernierMois = (new DateTimeImmutable('first day of this month 00:00'))->modify(AGENDA_HORIZON);
?>
<div class="calendar paper torn-both" aria-label="Calendrier des activités">
  <?php for ($mois = $premierMois; $mois <= $dernierMois; $mois = $mois->modify('+1 month')): ?>
    <section class="calendar-month" data-mois="<?= $mois->format('Y-m') ?>"<?= $mois != $premierMois ? ' hidden' : '' ?>>

      <div class="calendar-head">
        <button type="button" class="calendar-nav" data-sens="-1" aria-label="Mois précédent">‹</button>
        <h2><?= e(mois_fr($mois)) ?></h2>
        <button type="button" class="calendar-nav" data-sens="1" aria-label="Mois suivant">›</button>
      </div>

      <table class="calendar-grid">
        <thead>
          <tr>
            <?php foreach (['lun' => 'L', 'mar' => 'M', 'mer' => 'M', 'jeu' => 'J', 'ven' => 'V', 'sam' => 'S', 'dim' => 'D'] as $nom => $lettre): ?>
              <th scope="col"><abbr title="<?= $nom ?>"><?= $lettre ?></abbr></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach (semaines_du_mois($mois) as $semaine): ?>
            <tr>
              <?php foreach ($semaine as $jour): ?>
                <?php if ($jour === null): ?>
                  <td></td>
                  <?php continue; ?>
                <?php endif; ?>
                <?php
                  $date = $jour->format('Y-m-d');
                  $classes = ['calendar-day'];
                  if ($date < $aujourdhui) $classes[] = 'is-past';
                  if ($date === $aujourdhui) $classes[] = 'is-today';
                ?>
                <td>
                  <?php if (isset($parJour[$date])): ?>
                    <?php
                      $categories = categories_du_jour($parJour[$date]);
                      $titres = implode(', ', array_map(fn($e) => $e['titre'], $parJour[$date]));
                    ?>
                    <button type="button" class="<?= implode(' ', $classes) ?> has-events" data-date="<?= $date ?>"
                            aria-label="<?= e($jour->format('j') . ' ' . MOIS[(int) $jour->format('n')] . ' : ' . $titres) ?>">
                      <span class="calendar-number"><?= $jour->format('j') ?></span>
                      <span class="calendar-icons">
                        <?php foreach (array_slice($categories, 0, 3, true) as $icone => $libelle): ?>
                          <img src="<?= e($icone) ?>" alt="" title="<?= e($libelle) ?>">
                        <?php endforeach; ?>
                        <?php if (count($categories) > 3): ?>
                          <span class="calendar-more">+<?= count($categories) - 3 ?></span>
                        <?php endif; ?>
                      </span>
                    </button>
                  <?php else: ?>
                    <span class="<?= implode(' ', $classes) ?>">
                      <span class="calendar-number"><?= $jour->format('j') ?></span>
                    </span>
                  <?php endif; ?>
                </td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

    </section>
  <?php endfor; ?>
</div>
