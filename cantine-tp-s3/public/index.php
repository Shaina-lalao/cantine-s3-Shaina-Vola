<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/Database.php';

use App\Database;

Flight::set('flight.log_errors', true);
Flight::set('flight.views.path', __DIR__ . '/../views');

Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => '2026-03-02',
    ]);
});

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $data = Flight::request()->data;

    $client = $data->client ?? '';
    $menu = $data->menu ?? '';
    $couverts = $data->couverts ?? '';
    $dateDebut = $data->date_debut ?? '';
    $dateFin = $data->date_fin ?? '';
    $dateReservation = !empty($data->date_jour) ? $data->date_jour : '2026-03-02';

    if (!Database::validationSaisies($pdo, $client, $couverts, $menu, $dateDebut, $dateFin, $dateReservation)) {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => 'Réservation refusée : vérifiez vos saisies ou les dates.',
            'type' => 'erreur',
            'saisie' => $data->getData(),
            'dateJour' => $dateReservation,
        ]);
        return;
    }

    Database::enregistrerReservation($pdo, $client, $menu, (int) $couverts, $dateDebut, $dateFin, $dateReservation);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => 'Réservation confirmée !',
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => $dateReservation,
    ]);
});

Flight::start();
