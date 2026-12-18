<?php

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Devis;
use Bungalows\Base;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/seed.sql'));
$devis = new Devis($db);

// Test 1 : dates valides
$demande = [
    'id_bungalow' => 2,
    'arrivee' => '2026-12-20',
    'depart' => '2026-12-23',
    'adultes' => 2,
    'enfants' => 0
];

echo "TEST 1 : Dates valides\n";

$resultat = $devis->calculer($demande, '2026-12-18');

if ($resultat['reservable'] && $resultat['erreurs'] === []) { echo "PASS\n"; } else { echo "FAIL\n"; exit(1); }


// Test 2 : arrivée dans le passé
$demande = [
    'id_bungalow' => 2,
    'arrivee' => '2026-12-17',
    'depart' => '2026-12-23',
    'adultes' => 2,
    'enfants' => 0
];

echo "\nTEST 2 : Arrivée dans le passé\n";

$resultat = $devis->calculer($demande, '2026-12-18');

if (!$resultat['reservable'] && str_contains(implode(' ', $resultat['erreurs']), 'passé')) { echo "PASS\n"; } else { echo "FAIL\n"; exit(1); }


// Test 3 : date inexistante
$demande = [
    'id_bungalow' => 2,
    'arrivee' => '2026-02-30',
    'depart' => '2026-03-05',
    'adultes' => 2,
    'enfants' => 0
];

echo "\nTEST 3 : Date inexistante\n";

$resultat = $devis->calculer($demande, '2026-02-01');

if (!$resultat['reservable'] && count($resultat['erreurs']) === 1 && str_contains(implode(' ', $resultat['erreurs']), 'valide')) { echo "PASS\n"; } else { echo "FAIL\n"; exit(1); }


// Test 4 : départ avant arrivée
$demande = [
    'id_bungalow' => 2,
    'arrivee' => '2026-12-20',
    'depart' => '2026-12-19',
    'adultes' => 2,
    'enfants' => 0
];

echo "\nTEST 4 : Départ avant arrivée\n";

$resultat = $devis->calculer($demande, '2026-12-18');

if (!$resultat['reservable'] && str_contains(implode(' ', $resultat['erreurs']), 'après')) { echo "PASS\n"; } else { echo "FAIL\n"; exit(1); }
