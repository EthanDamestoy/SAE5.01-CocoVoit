<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('cgu', 'Legal::cgu');
$routes->get('confidentialite', 'Legal::confidentialite');

$routes->get('connexion', 'Connexion::index', ['filter' => 'invite']);
$routes->post('connexion', 'Connexion::connecter', ['filter' => 'invite']);
$routes->get('inscription', 'Inscription::index', ['filter' => 'invite']);
$routes->post('inscription', 'Inscription::creer', ['filter' => 'invite']);
$routes->get('inscription/code', 'Inscription::code', ['filter' => 'invite']);
$routes->post('inscription/code', 'Inscription::verifier', ['filter' => 'invite']);
$routes->post('inscription/renvoyer', 'Inscription::renvoyer', ['filter' => 'invite']);

$routes->get('acceptation', 'Legal::acceptation', ['filter' => 'connecte:sans-cgu']);
$routes->post('acceptation', 'Legal::accepter', ['filter' => 'connecte:sans-cgu']);
$routes->post('deconnexion', 'Connexion::deconnecter', ['filter' => 'connecte:sans-cgu']);

$routes->get('/', 'Accueil::index', ['filter' => 'connecte']);
$routes->get('trajets', 'Trajets::index', ['filter' => 'connecte']);

$routes->get('profil', 'Profil::index', ['filter' => 'connecte']);
$routes->get('profil/edit', 'Profil::edit', ['filter' => 'connecte']);
$routes->post('profil/update', 'Profil::update', ['filter' => 'connecte']);
$routes->view('profil/compte', 'profil/compte', ['filter' => 'connecte', 'utilisateur' => []]);
$routes->view('profil/mot-de-passe', 'profil/mot_de_passe', ['filter' => 'connecte']);
$routes->view('profil/vehicules', 'profil/vehicules', ['filter' => 'connecte', 'vehicules' => []]);
$routes->view('profil/vehicules/ajouter', 'profil/vehicule_form', ['filter' => 'connecte']);
$routes->get('profil/vehicules/modifier/(:num)', static fn(string $id = '') => view('profil/vehicule_form', [
    'vehicule' => ['id_vehicule' => $id],
]), ['filter' => 'connecte']);
$routes->view('profil/avis', 'profil/avis', ['filter' => 'connecte', 'avisRecus' => [], 'avisDonnes' => []]);
$routes->get('profil/public/(:num)', static fn(string $id = '') => view('profil/public', [
    'utilisateur' => ['id_user' => $id],
]), ['filter' => 'connecte']);
