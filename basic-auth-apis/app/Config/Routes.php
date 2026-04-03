<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// API routes 


$routes->group('product',["namespace"=>"App\Controllers\Api","filter"=>"basic_auth"], function ($routes) {


// --------------add product ------------------

$routes->post('add','ProductController::addProduct');


// --------------list product ------------------

$routes->get('list','ProductController::listProduct');

// --------------Single product ------------------

$routes->get('(:num)','ProductController::getSingleProduct/$1');


// --------------Update product ------------------

$routes->put('(:num)','ProductController::updateProduct/$1');


// --------------Delete product ------------------


$routes->delete('(:num)','ProductController::deleteProduct/$1');



});