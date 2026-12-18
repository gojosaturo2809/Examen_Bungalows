<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Devis;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
$db->exec("UPDATE reservation SET statut = 'ANNULEE' WHERE id = 4");
$devis = new Devis($db);

$cas = [
    ['date impossible', ['id_bungalow' => 2, 'arrivee' => '2027-02-30', 'depart' => '2027-03-04', 'adultes' => 2, 'enfants' => 0], '2026-12-18', 'date saisie n\'est pas valide'],
    ['arrivée passée', ['id_bungalow' => 1, 'arrivee' => '2026-12-10', 'depart' => '2026-12-12', 'adultes' => 2, 'enfants' => 0], '2026-12-18', 'passé'],
    ['départ égal arrivée', ['id_bungalow' => 2, 'arrivee' => '2027-02-10', 'depart' => '2027-02-10', 'adultes' => 2, 'enfants' => 0], '2026-12-18', 'après'],
    ['capacité enfants arrondie', ['id_bungalow' => 1, 'arrivee' => '2027-02-10', 'depart' => '2027-02-13', 'adultes' => 2, 'enfants' => 1], '2026-12-18', 'capacité'],
    ['capacité exacte', ['id_bungalow' => 2, 'arrivee' => '2027-02-10', 'depart' => '2027-02-13', 'adultes' => 2, 'enfants' => 4], '2026-12-18', null],
    ['aucun adulte', ['id_bungalow' => 2, 'arrivee' => '2027-02-10', 'depart' => '2027-02-13', 'adultes' => 0, 'enfants' => 1], '2026-12-18', 'au moins un adulte'],
    ['31 nuits', ['id_bungalow' => 2, 'arrivee' => '2027-02-10', 'depart' => '2027-03-13', 'adultes' => 2, 'enfants' => 0], '2026-12-18', '30 nuits'],
    ['chevauchement réservation', ['id_bungalow' => 1, 'arrivee' => '2027-01-13', 'depart' => '2027-01-15', 'adultes' => 2, 'enfants' => 0], '2026-12-18', 'pas disponible'],
    ['réservation annulée ignorée', ['id_bungalow' => 1, 'arrivee' => '2027-01-14', 'depart' => '2027-01-16', 'adultes' => 2, 'enfants' => 0], '2026-12-18', null],
    ['arrivée jour de départ', ['id_bungalow' => 1, 'arrivee' => '2027-01-16', 'depart' => '2027-01-18', 'adultes' => 2, 'enfants' => 0], '2026-12-18', null],
    ['fermeture', ['id_bungalow' => 2, 'arrivee' => '2027-03-02', 'depart' => '2027-03-04', 'adultes' => 2, 'enfants' => 0], '2026-12-18', 'pas disponible'],
    ['jour de fermeture', ['id_bungalow' => 2, 'arrivee' => '2027-02-27', 'depart' => '2027-03-01', 'adultes' => 2, 'enfants' => 0], '2026-12-18', null],
    ['bungalow inexistant', ['id_bungalow' => 999, 'arrivee' => '2027-02-10', 'depart' => '2027-02-13', 'adultes' => 2, 'enfants' => 0], '2026-12-18', 'n\'existe pas'],
];

$echecs = 0;
foreach ($cas as [$nom, $demande, $jour, $fragmentAttendu]) {
    $resultat = $devis->calculer($demande, $jour);
    $erreurs = implode(' ', $resultat['erreurs']);
    $ok = $fragmentAttendu === null
        ? $resultat['reservable'] === true && $resultat['message'] === 'demande acceptable'
        : str_contains(mb_strtolower($erreurs), mb_strtolower($fragmentAttendu));
    echo ($ok ? '[PASS] ' : '[FAIL] ') . $nom . PHP_EOL;
    $echecs += $ok ? 0 : 1;
}

exit($echecs === 0 ? 0 : 1);
