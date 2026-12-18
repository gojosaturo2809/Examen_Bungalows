<?php

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Devis;

$devis = new Devis();

// Test 1 : dates valides
$demande = [
    'arrivee' => '2026-12-20',
    'depart' => '2026-12-23'
];

echo "TEST 1 : Dates valides\n";

$resultat = $devis->calculer($demande, '2026-12-18');

print_r($resultat);


// Test 2 : arrivée dans le passé
$demande = [
    'arrivee' => '2026-12-17',
    'depart' => '2026-12-23'
];

echo "\nTEST 2 : Arrivée dans le passé\n";

$resultat = $devis->calculer($demande, '2026-12-18');

print_r($resultat);


// Test 3 : date inexistante
$demande = [
    'arrivee' => '2026-02-30',
    'depart' => '2026-03-05'
];

echo "\nTEST 3 : Date inexistante\n";

$resultat = $devis->calculer($demande, '2026-02-01');

print_r($resultat);


// Test 4 : départ avant arrivée
$demande = [
    'arrivee' => '2026-12-20',
    'depart' => '2026-12-19'
];

echo "\nTEST 4 : Départ avant arrivée\n";

$resultat = $devis->calculer($demande, '2026-12-18');

print_r($resultat);