<?php
/* =========================================================
   Associations partenaires (affichées sur partenaires.php)

   Pour ajouter un partenaire, copier un bloc [ ... ], et remplir :
     nom          nom de l'association
     description  une ou deux phrases
     lien         adresse de son site (facultatif, '' si aucun)
     logo         nom du fichier déposé dans img/partenaires/ (facultatif, '' si aucun :
                  l'initiale du nom est affichée à la place)

   ⚠ Les trois partenaires ci-dessous sont des EXEMPLES à remplacer.
   ========================================================= */

const PARTENAIRES = [
    [
        'nom'         => 'Association partenaire',
        'description' => 'Exemple à remplacer : une phrase qui présente l’association et ce que vous faites ensemble.',
        'lien'        => '',
        'logo'        => '',
    ],
    [
        'nom'         => 'Collectif du quartier',
        'description' => 'Exemple à remplacer : co-organisation d’événements, prêt de matériel…',
        'lien'        => '',
        'logo'        => '',
    ],
    [
        'nom'         => 'Lieu ami',
        'description' => 'Exemple à remplacer : un autre lieu culturel avec qui La Galerie partage des artistes.',
        'lien'        => '',
        'logo'        => '',
    ],
];
