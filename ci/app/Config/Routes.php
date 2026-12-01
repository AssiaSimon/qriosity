<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Accueil;
use App\Controllers\About;
use App\Controllers\Admin;
use App\Controllers\Compte;
use App\Controllers\Actualite;
use App\Controllers\LivreOr;
use App\Controllers\Oeuvre;
use App\Controllers\Exposant;
use App\Controllers\Ticket;

/** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');
$routes->get('/', [Accueil::class, 'afficher']);

$routes->get('about/afficher', [About::class, 'afficher']);

$routes->get('admin/afficher', [Admin::class, 'afficher']);

$routes->get('compte/lister', [Compte::class, 'lister']);
$routes->get('compte/lister/(:num)',[Compte::class, 'modifier_etat']);

$routes->get('actualite/afficher', [Actualite::class, 'afficher']);
$routes->get('actualite/afficher/(:num)', [Actualite::class, 'afficher']);

$routes->get('livreor/afficher', [LivreOr::class, 'afficher']);

$routes->get('compte/creer', [Compte::class, 'creer']);
$routes->post('compte/creer', [Compte::class, 'creer']);
// $routes->match(["get","post"],'compte/creer', [Compte::class, 'creer']);

$routes->get('livreor/ajouter', [LivreOr::class, 'ajouter']);
$routes->post('livreor/ajouter', [LivreOr::class, 'ajouter']);

$routes->get('oeuvre/afficher', [Oeuvre::class, 'afficher']);
$routes->get('oeuvre/afficher/(:segment)', [Oeuvre::class, 'afficher1']);
$routes->get('exposant/afficher', [Exposant::class, 'afficher']);
$routes->get('exposant/afficher/(:segment)', [Exposant::class, 'afficher1']);

$routes->get('compte/connecter', [Compte::class, 'connecter']);
$routes->post('compte/connecter', [Compte::class, 'connecter']);
$routes->get('compte/deconnecter', [Compte::class, 'deconnecter']);
$routes->get('compte/afficher_profil', [Compte::class, 'afficher_profil']);

$routes->get('ticket/afficher', [Ticket::class, 'afficher']);
$routes->get('ticket/afficher/(:num)', [Ticket::class, 'supprime_ticket']);
$routes->get('ticket/creer', [Ticket::class, 'creer']);
$routes->post('ticket/creer', [Ticket::class, 'creer']);


?>