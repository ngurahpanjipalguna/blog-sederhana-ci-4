<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Auth routes
$routes->get('/auth/login', 'Auth::login');
$routes->post('/auth/attemptLogin', 'Auth::attemptLogin');
$routes->get('/auth/logout', 'Auth::logout');

// Blog routes - public
$routes->get('/blog', 'Blog::index');

// Blog routes - admin only (must come before wildcard route)
$routes->group('blog', ['filter' => 'admin'], function($routes) {
    $routes->get('create', 'Blog::create');
    $routes->post('store', 'Blog::store');
    $routes->get('edit/(:num)', 'Blog::edit/$1');
    $routes->post('update/(:num)', 'Blog::update/$1');
    $routes->get('delete/(:num)', 'Blog::delete/$1');
});

// Blog routes - wildcard (must be last)
$routes->get('/blog/(:segment)', 'Blog::show/$1');
