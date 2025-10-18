<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//Desplegar la vista
$routes->get('websocket', 'WebSocketController::index');

// Rutas para el módulo de Averías
$routes->get('averias', 'AveriasController::index');
$routes->get('averias/solucionadas', 'AveriasController::solucionadas');
$routes->get('averias/registrar', function() { return view('averias/registrar'); });

// APIs JSON para WebSocket
$routes->post('public/api/averias/registrar', 'AveriasController::agregarRegistro');
$routes->get('public/api/averias/listar', 'AveriasController::listarAverias');
$routes->get('public/api/averias/solucionadas', 'AveriasController::listarSolucionadas');
$routes->put('public/api/averias/atender/(:num)', 'AveriasController::marcarAtendida/$1');