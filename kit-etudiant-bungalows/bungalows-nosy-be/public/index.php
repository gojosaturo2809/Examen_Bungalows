<?php

declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Devis;
use Bungalows\Reservation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::set('flight.log_errors', true);


/**
 * Affiche les détails d'une erreur.
 */
function afficherErreur(Throwable $e): void
{
    echo '<pre>';
    echo 'Erreur : ' . $e->getMessage() . "\n";
    echo 'Fichier : ' . $e->getFile() . "\n";
    echo 'Ligne : ' . $e->getLine() . "\n";
    echo $e->getTraceAsString();
    echo '</pre>';
}


/**
 * Affiche la page principale.
 */
function page(array $extra = []): void
{
    try {
        $db = Base::ouvrir();

        Flight::render('accueil', $extra + [
            'bungalows' => $db->query(
                'SELECT * FROM bungalow ORDER BY id'
            )->fetchAll(),

            'reservations' => $db->query(
                'SELECT r.*, b.nom AS bungalow
                 FROM reservation r
                 JOIN bungalow b ON b.id = r.id_bungalow
                 ORDER BY r.arrivee, r.id'
            )->fetchAll(),

            'jour' => jourDuFormulaire(),
            'saisie' => [],
            'resultat' => null,
            'message' => null
        ]);

    } catch (Throwable $e) {
        afficherErreur($e);
    }
}


/**
 * Récupère les données du formulaire.
 */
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
        'enfants' => (int) $d->enfants
    ];
}


/**
 * Récupère la date du jour utilisée pour la simulation.
 */
function jourDuFormulaire(): string
{
    $request = Flight::request();

    $jour = (string) (
        $request->data->jour
        ?: $request->query->jour
    );

    return $jour !== '' ? $jour : date('Y-m-d');
}


/* =========================
   ROUTES
   ========================= */


/**
 * Page d'accueil.
 */
Flight::route('GET /', function () {
    page();
});


/**
 * Affichage de la page des devis.
 */
Flight::route('GET /devis', function () {
    page();
});


/**
 * Calculer un devis.
 */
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

    } catch (Throwable $e) {
        afficherErreur($e);
    }
});


/**
 * Enregistrer une réservation.
 */
Flight::route('POST /reserver', function () {
    try {
        $donnees = demande();
        $jour = jourDuFormulaire();

        $request = Flight::request();

        $taxe = (int) $request->data->taxe;
        $verse = (int) $request->data->verse;

        $reservation = new Reservation(Base::ouvrir());

        $id = $reservation->reserver(
            $donnees,
            $jour,
            $taxe,
            $verse
        );

        Flight::redirect('/?reservation=' . $id);

    } catch (Throwable $e) {
        afficherErreur($e);
    }
});


/**
 * Annuler une réservation.
 */
Flight::route('POST /annuler/@id', function ($id) {
    try {
        $jour = jourDuFormulaire();

        $reservation = new Reservation(Base::ouvrir());

        $resultat = $reservation->annuler((int) $id, $jour);

        echo '<pre>';
        print_r($resultat);
        echo '</pre>';

    } catch (Throwable $e) {
        http_response_code(500);

        echo '<pre>';
        echo "ERREUR D'ANNULATION\n\n";
        echo 'Type : ' . get_class($e) . "\n";
        echo 'Message : ' . $e->getMessage() . "\n";
        echo 'Fichier : ' . $e->getFile() . "\n";
        echo 'Ligne : ' . $e->getLine() . "\n\n";
        echo "TRACE :\n";
        echo $e->getTraceAsString();
        echo '</pre>';
    }
});

/**
 * Démarrer FlightPHP.
 */
Flight::start();
