<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Fidelite;

$casPourcentage = [
    ['0 séjours', 0, false, 0],
    ['1 séjour', 1, false, 0],
    ['2 séjours', 2, false, 5],
    ['4 séjours', 4, false, 5],
    ['5 séjours', 5, false, 8],
    ['6 séjours', 6, false, 8],
    ['5 séjours en haute saison', 5, true, 0],
];

$echecs = 0;
foreach ($casPourcentage as [$nom, $nbSejours, $hauteSaison, $attendu]) {
    $obtenu = Fidelite::pourcentage($nbSejours, $hauteSaison);
    $ok = $obtenu === $attendu;
    echo ($ok ? '[PASS] ' : '[FAIL] ') . $nom . PHP_EOL;
    $echecs += $ok ? 0 : 1;
}

$casMontant = [
    ['remise de 8 %', 936000, 8, 74880],
    ['remise de 5 %', 936000, 5, 46800],
    ['arrondi de 5,25 à 5', 105, 5, 5],
];

foreach ($casMontant as [$nom, $sousTotal, $pourcentage, $attendu]) {
    $obtenu = Fidelite::montant($sousTotal, $pourcentage);
    $ok = $obtenu === $attendu;
    echo ($ok ? '[PASS] ' : '[FAIL] ') . $nom . PHP_EOL;
    $echecs += $ok ? 0 : 1;
}

$casHauteSaison = [
    ['trois nuits basse saison', [100, 100, 100], false],
    ['une nuit haute saison', [100, 150, 100], true],
    ['nuits moyenne saison', [120, 120], false],
    ['aucune nuit', [], false],
    // Du 14 au 16 juillet inclut les nuits des 14 et 15 juillet.
    // Le 15 juillet est la première nuit de haute saison : [100, 150].
    ['séjour du 14 au 16 juillet', [100, 150], true],
];

foreach ($casHauteSaison as [$nom, $coefficients, $attendu]) {
    $obtenu = Fidelite::contientHauteSaison($coefficients);
    $ok = $obtenu === $attendu;
    echo ($ok ? '[PASS] ' : '[FAIL] ') . $nom . PHP_EOL;
    $echecs += $ok ? 0 : 1;
}

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
$jour = '2026-12-18';

$ajouterReservation = $db->prepare(
    'INSERT INTO reservation
        (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
         statut, net, taxe, verse, cree_le)
     VALUES (1, :nom, :email, :arrivee, :depart, 1, 0,
             :statut, 100000, 2000, 30000, :cree_le)'
);
$ajouterReservation->execute([
    'nom' => 'Client test annulation',
    'email' => 'rakoto@exemple.mg',
    'arrivee' => '2026-10-01',
    'depart' => '2026-10-03',
    'statut' => 'ANNULEE',
    'cree_le' => '2026-09-01',
]);
$ajouterReservation->execute([
    'nom' => 'Client test date égale',
    'email' => 'egalite@exemple.mg',
    'arrivee' => '2026-12-16',
    'depart' => $jour,
    'statut' => 'CONFIRMEE',
    'cree_le' => '2026-12-01',
]);

$casComptage = [
    ['Faly', 'faly@exemple.mg', 5],
    ['Rakoto', 'rakoto@exemple.mg', 2],
    ['Rasoa', 'rasoa@exemple.mg', 0],
    ['client inconnu', 'inconnu@exemple.mg', 0],
    ['email avec casse et espaces', '  FALY@Exemple.MG ', 5],
    ['départ le jour du jour simulé', 'egalite@exemple.mg', 1],
];

foreach ($casComptage as [$nom, $email, $attendu]) {
    $obtenu = Fidelite::compterSejoursTermines($db, $email, $jour);
    $ok = $obtenu === $attendu;
    echo ($ok ? '[PASS] ' : '[FAIL] ') . $nom . PHP_EOL;
    $echecs += $ok ? 0 : 1;
}

exit($echecs === 0 ? 0 : 1);
