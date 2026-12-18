<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('cgu', 'Legal::cgu');
$routes->get('confidentialite', 'Legal::confidentialite');

$routes->get('connexion', 'Connexion::index', ['filter' => 'invite']);
$routes->post('connexion', 'Connexion::connecter', ['filter' => 'invite']);

$routes->get('oublie', 'Oublie::index', ['filter' => 'invite']);
$routes->post('oublie', 'Oublie::envoyer', ['filter' => 'invite']);
$routes->get('oublie/(:alphanum)', 'Oublie::nouveau/$1', ['filter' => 'invite']);
$routes->post('oublie/(:alphanum)', 'Oublie::reinitialiser/$1', ['filter' => 'invite']);

$routes->get('inscription', 'Inscription::index', ['filter' => 'invite']);
$routes->post('inscription', 'Inscription::creer', ['filter' => 'invite']);
$routes->get('inscription/code', 'Inscription::code', ['filter' => 'invite']);
$routes->post('inscription/code', 'Inscription::verifier', ['filter' => 'invite']);
$routes->post('inscription/renvoyer', 'Inscription::renvoyer', ['filter' => 'invite']);

$routes->post('deconnexion', 'Connexion::deconnecter', ['filter' => 'connecte']);

$routes->addRedirect('/', 'trajets');
$routes->get('trajets', 'Trajets::index', ['filter' => 'connecte']);
$routes->get('trajets/nouveau', 'Trajets::nouveau', ['filter' => 'connecte']);
$routes->post('trajets/nouveau', 'Trajets::creer', ['filter' => 'connecte']);

$routes->get('trajets/map', 'Trajets::map', ['filter' => 'connecte']);
$routes->get('trajets/get', 'API::getTrajet', ['filter' => 'connecte']);

$routes->post('trajets/(:num)/reserver', 'Reservations::reserver/$1', ['filter' => 'connecte']);
$routes->get('paiement/succes', 'Reservations::paiementReussi', ['filter' => 'connecte']);
$routes->get('paiement/annule', 'Reservations::paiementAnnule', ['filter' => 'connecte']);
$routes->post('reservations/(:num)/annuler', 'Reservations::annuler/$1', ['filter' => 'connecte']);

$routes->get('messages', 'Messages::index', ['filter' => 'connecte']);
$routes->get('messages/trajet/(:num)', 'Messages::discussion/$1', ['filter' => 'connecte']);
$routes->post('messages/trajet/(:num)', 'Messages::envoyer/$1', ['filter' => 'connecte']);
$routes->get('messages/trajet/(:num)/nouveaux', 'Messages::nouveaux/$1', ['filter' => 'connecte']);

$routes->get('profil', 'Profil::index', ['filter' => 'connecte']);
$routes->post('profil/photo', 'Profil::modifierPhoto', ['filter' => 'connecte']);
$routes->post('profil/preferences', 'Profil::preferences', ['filter' => 'connecte']);
$routes->post('profil/email', 'Profil::modifierEmail', ['filter' => 'connecte']);
$routes->post('profil/mot-de-passe', 'Profil::changerMotDePasse', ['filter' => 'connecte']);
$routes->post('profil/supprimer', 'Profil::supprimerCompte', ['filter' => 'connecte']);
$routes->post('profil/carte', 'CarteBancaire::ajouter', ['filter' => 'connecte']);
$routes->get('profil/carte', 'CarteBancaire::enregistrer', ['filter' => 'connecte']);
$routes->post('profil/carte/supprimer', 'CarteBancaire::supprimer', ['filter' => 'connecte']);
$routes->get('profil/public/(:num)', 'Profil::profilPublic/$1', ['filter' => 'connecte']);
$routes->post('profil/vehicules/ajouter', 'Profil::ajouterVehicule', ['filter' => 'connecte']);
$routes->post('profil/vehicules/supprimer/(:num)', 'Profil::supprimerVehicule/$1', ['filter' => 'connecte']);
$routes->post('profil/vehicules/modifier/(:num)', 'Profil::mettreAJourVehicule/$1', ['filter' => 'connecte']);
