<?php
declare(strict_types=1);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

error_reporting(E_ALL);


// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Devis;
use Bungalows\Reservation;


Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::set('flight.log_errors', true);
/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    try {
        $db = Base::ouvrir();
        Flight::render('accueil', $extra + [
            'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
            'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
            'jour' => jourDuFormulaire(),
            'saisie' => [],
            'resultat' => null,
            'message' => null,
        ]);
    } catch (Exception $e) {
        error_log($e->getMessage());
        Flight::halt(500, 'Une erreur est survenue.');
    }
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus

Flight::route('POST /devis', function () {
    try {
        $donnees = demande();
        $jour = jourDuFormulaire();

        $devis = new Devis(Base::ouvrir());

        $resultat = $devis->calculer($donnees, $jour);

        page([
            'saisie' => $donnees,
            'resultat' => $resultat
        ]);

    } catch (\Throwable $e) {
        echo '<pre>';
        echo 'Erreur : ' . $e->getMessage() . "\n";
        echo 'Fichier : ' . $e->getFile() . "\n";
        echo 'Ligne : ' . $e->getLine() . "\n";
        echo $e->getTraceAsString();
        echo '</pre>';
    }
});
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation



Flight::route('POST /annuler/@id', function (int $id) {
    $reservation = new Reservation(Base::ouvrir());

    $jour = $_POST['jour'] ?? date('Y-m-d');

    $resultat = $reservation->annuler($id, $jour);

    Flight::redirect('/devis');
});
Flight::start();
