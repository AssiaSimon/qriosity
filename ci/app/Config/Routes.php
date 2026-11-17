<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Accueil;
use App\Controllers\About;
use App\Controllers\Admin;
use App\Controllers\Compte;
use App\Controllers\Actualite;
use App\Controllers\LivreOr;
use App\Controllers\Oeuvre;

/** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');
$routes->get('/', [Accueil::class, 'afficher']);

$routes->get('about/afficher', [About::class, 'afficher']);
$routes->get('admin/afficher', [Admin::class, 'afficher']);
$routes->get('compte/lister', [Compte::class, 'lister']);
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