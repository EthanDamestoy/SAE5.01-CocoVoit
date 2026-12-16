<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Accessibles à tous
$routes->get('cgu', 'Legal::cgu');
$routes->get('confidentialite', 'Legal::confidentialite');

// Visiteurs non connectés
$routes->group('', ['filter' => 'invite'], static function (RouteCollection $routes): void {
    $routes->get('connexion', 'Connexion::index');
    $routes->post('connexion', 'Connexion::connecter');
    $routes->get('inscription', 'Inscription::index');
    $routes->post('inscription', 'Inscription::creer');
    $routes->get('inscription/code', 'Inscription::code');
    $routes->post('inscription/code', 'Inscription::verifier');
    $routes->post('inscription/renvoyer', 'Inscription::renvoyer');
});

// Connectés, même sans avoir accepté les CGU
$routes->group('', ['filter' => 'connecte:sans-cgu'], static function (RouteCollection $routes): void {
    $routes->get('acceptation', 'Legal::acceptation');
    $routes->post('acceptation', 'Legal::accepter');
    $routes->post('deconnexion', 'Connexion::deconnecter');
});

// Connectés ayant accepté les CGU
$routes->group('', ['filter' => 'connecte'], static function (RouteCollection $routes): void {
    $routes->get('/', 'Accueil::index');
    $routes->get('trajets', 'Trajets::index');
});

// Administrateurs
$routes->group('admin', ['filter' => 'admin'], static function (RouteCollection $routes): void {
    // Signalements, blocage de comptes...
});

$routes->post('trajets/validate', 'Trajets::validateTrajet');