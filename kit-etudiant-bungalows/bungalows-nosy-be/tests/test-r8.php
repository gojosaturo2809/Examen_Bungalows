<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Devis;
use Bungalows\Dates;

$devis = new Devis(Base::enMemoire());
$cas = [
    ['1 nuit', 1, 0],
    ['6 nuits', 6, 0],
    ['7 nuits', 7, 10],
    ['10 nuits', 10, 10],
    ['13 nuits', 13, 10],
    ['14 nuits', 14, 15],
    ['20 nuits', 20, 15],
];

$echecs = 0;
foreach ($cas as [$nom, $nuits, $pourcentageAttendu]) {
    $sousTotal = $nuits * 100000;
    $montantAttendu = (int) round($sousTotal * $pourcentageAttendu / 100, 0, PHP_ROUND_HALF_UP);
    $remise = $devis->calculerRemiseLongueDuree($nuits, $sousTotal);
    $netAttendu = $sousTotal - $montantAttendu;
    $netObtenu = $sousTotal - $remise['montant'];
    $ok = $remise['pourcentage'] === $pourcentageAttendu
        && $remise['montant'] === $montantAttendu
        && $netObtenu === $netAttendu;

    echo ($ok ? '[PASS] ' : '[FAIL] ') . $nom . PHP_EOL;
    $echecs += $ok ? 0 : 1;
}

$casDates = [
    ['écart de 1 nuit', '2027-02-10', '2027-02-11', 1],
    ['écart de 7 nuits', '2027-02-10', '2027-02-17', 7],
    ['départ égal arrivée donne zéro nuit', '2027-02-10', '2027-02-10', 0],
];
foreach ($casDates as [$nom, $arrivee, $depart, $attendu]) {
    $obtenu = Dates::ecartJours($arrivee, $depart);
    $ok = $obtenu === $attendu;
    echo ($ok ? '[PASS] ' : '[FAIL] ') . $nom . PHP_EOL;
    $echecs += $ok ? 0 : 1;
}

$dateInvalide = Dates::lire('2027-02-30') === null;
echo ($dateInvalide ? '[PASS] date invalide reconnue' : '[FAIL] date invalide reconnue') . PHP_EOL;
$echecs += $dateInvalide ? 0 : 1;

$arrondi = $devis->calculerRemiseLongueDuree(7, 105);
$arrondiCorrect = $arrondi['montant'] === 11;
echo ($arrondiCorrect ? '[PASS] arrondi monétaire 10,5 vers 11' : '[FAIL] arrondi monétaire 10,5 vers 11') . PHP_EOL;
$echecs += $arrondiCorrect ? 0 : 1;

exit($echecs === 0 ? 0 : 1);
