<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

//route pour l'auth
$routes->get('/', 'Auth::index');
$routes->post('/auth/loginAjax', 'Auth::loginAjax');
$routes->post('/auth/register', 'Auth::register');
$routes->get('/auth/logout', 'Auth::logout');

//route vers le home
$routes->get('/home', 'Home::index');

//route pour game
$routes->get('/game', 'Game::index');
$routes->post('/game/add', 'Game::add');
$routes->post('/game/edit', 'Game::edit');
$routes->post('/game/delete/(:num)', 'Game::delete/$1');

//route pour article
$routes->get('/article', 'Article::index');
$routes->post('/article/add', 'Article::add');
$routes->post('/article/edit', 'Article::edit');
$routes->post('/article/delete/(:num)', 'Article::delete/$1');

//route pour actu
$routes->get('/actu', 'Actu::index');
$routes->post('/actu/add', 'Actu::add');
$routes->post('/actu/edit', 'Actu::edit');
$routes->post('/actu/delete/(:num)', 'Actu::delete/$1');

//route pour membres
$routes->get('/membres', 'Membres::index');

//route pour profil
$routes->get('/profil', 'Profil::index');
$routes->post('/profil/uploadAvatar', 'Profil::uploadAvatar');
$routes->post('/profil/update', 'Profil::update');
$routes->post('/profil/updatePassword', 'Profil::updatePassword');
$routes->get('/profil/show/(:num)', 'Profil::show/$1');
$routes->post('/profil/desactivate', 'Profil::desactivate');

// routes pour challenge
$routes->get('/challenge', 'Challenge::index');
$routes->post('/challenge/send', 'Challenge::send');
$routes->post('/challenge/accept/(:num)', 'Challenge::accept/$1');
$routes->post('/challenge/refuse/(:num)', 'Challenge::refuse/$1');
$routes->post('/challenge/delete/(:num)', 'Challenge::delete/$1');
$routes->post('/challenge/uploadProof/(:num)', 'Challenge::uploadProof/$1');
$routes->post('/challenge/terminer/(:num)', 'Challenge::terminer/$1');

//routes pour admin 
$routes->get('/admin', 'Admin::index');
$routes->post('/admin/deleteGame/(:num)', 'Admin::deleteGame/$1');
$routes->post('/admin/deleteArticle/(:num)', 'Admin::deleteArticle/$1');
$routes->post('/admin/deleteActu/(:num)', 'Admin::deleteActu/$1');
$routes->get('/admin/toggleUser/(:num)', 'Admin::toggleUser/$1');

// routes pour Like et commentaires
$routes->get('/like/toggle/(:num)', 'Like::toggle/$1');
$routes->post('/commentaire/add', 'Commentaire::add');
