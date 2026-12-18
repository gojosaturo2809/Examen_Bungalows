<?php

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;

$db = Base::ouvrir();

$dispo = new Disponibilite($db);

$tests = [
    [
        'Ylang occupé',
        1,
        '2027-01-14',
        '2027-01-16',
        false
    ],
    [
        'Ylang disponible',
        1,
        '2027-01-16',
        '2027-01-18',
        true
    ],
    [
        'Ylang chevauchement',
        1,
        '2027-01-13',
        '2027-01-15',
        false
    ],
    [
        'Vanille fermeture',
        2,
        '2027-03-02',
        '2027-03-04',
        false
    ],
    [
        'Vanille avant fermeture',
        2,
        '2027-02-27',
        '2027-03-01',
        true
    ],
    [
        'Vanille après fermeture',
        2,
        '2027-03-08',
        '2027-03-10',
        true
    ],
];

foreach ($tests as [$nom, $id, $arrivee, $depart, $attendu]) {

    $resultat = $dispo->estDisponible(
        $id,
        $arrivee,
        $depart
    );

    $ok = $resultat === $attendu;

    echo ($ok ? '[OK] ' : '[ERREUR] ')
        . $nom
        . PHP_EOL;
}
$resultat = $dispo->estDisponible(
    1,
    '2027-01-14',
    '2027-01-16',
    4
);
echo ($resultat ? '[OK] Exclusion réservation 4' : '[ERREUR] Exclusion réservation 4') . PHP_EOL;
if (!$resultat) {
    exit(1);
}
