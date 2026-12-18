<?php

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Devis;

$db = Base::ouvrir();
$devis = new Devis($db);

// Demande de référence
$demandeBase = [
    'id_bungalow' => 1,
    'nom_client' => 'Rakoto Andrianina',
    'email' => 'rakoto@exemple.mg',
    'arrivee' => '2026-12-20',
    'depart' => '2026-12-23',
    'adultes' => 2,
    'enfants' => 0
];

function executerTest(
    string $titre,
    Devis $devis,
    array $demande,
    string $jour
): void {
    echo "\n====================================\n";
    echo $titre . "\n";
    echo "====================================\n";

    $resultat = $devis->calculer($demande, $jour);

    print_r($resultat);
}


// TEST 1 : Demande valide
executerTest(
    "TEST 1 : Demande valide",
    $devis,
    $demandeBase,
    '2026-12-18'
);


// TEST 2 : Arrivée dans le passé
$demande = $demandeBase;
$demande['arrivee'] = '2026-12-17';
$demande['depart'] = '2026-12-23';

executerTest(
    "TEST 2 : Arrivée dans le passé",
    $devis,
    $demande,
    '2026-12-18'
);


// TEST 3 : Date inexistante
$demande = $demandeBase;
$demande['arrivee'] = '2026-02-30';
$demande['depart'] = '2026-03-05';

executerTest(
    "TEST 3 : Date inexistante",
    $devis,
    $demande,
    '2026-02-01'
);


// TEST 4 : Départ avant arrivée
$demande = $demandeBase;
$demande['arrivee'] = '2026-12-20';
$demande['depart'] = '2026-12-19';

executerTest(
    "TEST 4 : Départ avant arrivée",
    $devis,
    $demande,
    '2026-12-18'
);


// TEST 5 : Départ égal à l'arrivée
$demande = $demandeBase;
$demande['arrivee'] = '2026-12-20';
$demande['depart'] = '2026-12-20';

executerTest(
    "TEST 5 : Départ égal à l'arrivée",
    $devis,
    $demande,
    '2026-12-18'
);


// TEST 6 : Aucun adulte
$demande = $demandeBase;
$demande['adultes'] = 0;

executerTest(
    "TEST 6 : Aucun adulte",
    $devis,
    $demande,
    '2026-12-18'
);


// TEST 7 : Capacité dépassée
$demande = $demandeBase;
$demande['adultes'] = 4;
$demande['enfants'] = 2;

executerTest(
    "TEST 7 : Capacité dépassée",
    $devis,
    $demande,
    '2026-12-18'
);


// TEST 8 : Bungalow inexistant
$demande = $demandeBase;
$demande['id_bungalow'] = 999;

executerTest(
    "TEST 8 : Bungalow inexistant",
    $devis,
    $demande,
    '2026-12-18'
);


// TEST 9 : Séjour de plus de 30 nuits
$demande = $demandeBase;
$demande['arrivee'] = '2026-12-20';
$demande['depart'] = '2027-01-21';

executerTest(
    "TEST 9 : Séjour de plus de 30 nuits",
    $devis,
    $demande,
    '2026-12-18'
);


// TEST 10 : Séjour de 30 nuits
$demande = $demandeBase;
$demande['arrivee'] = '2026-12-20';
$demande['depart'] = '2027-01-19';

executerTest(
    "TEST 10 : Séjour de 30 nuits",
    $devis,
    $demande,
    '2026-12-18'
);
