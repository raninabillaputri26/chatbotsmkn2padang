<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public chatbot
$routes->get('/', 'Chatbot::index');
$routes->post('/ask', 'Chatbot::ask');

// Auth
$routes->get('/admin', 'Auth::login');
$routes->post('/admin/login', 'Auth::doLogin');
$routes->get('/admin/logout', 'Auth::logout');

// Dashboard
$routes->get('/admin/dashboard', 'Admin::index', ['filter' => 'auth']);

/*
 * Intents
 */
$routes->get('/admin/intents', 'Admin::intents', ['filter' => 'auth']);
$routes->post('/admin/intents/save', 'Admin::saveIntent', ['filter' => 'auth']);
$routes->post('/admin/intents/delete', 'Admin::deleteIntent', ['filter' => 'auth']);

/*
 * Patterns
 */
$routes->get('/admin/patterns', 'Admin::patterns', ['filter' => 'auth']);
$routes->post('/admin/patterns/save', 'Admin::savePattern', ['filter' => 'auth']);
$routes->post('/admin/patterns/delete', 'Admin::deletePattern', ['filter' => 'auth']);

/*
 * Responses
 */
$routes->get('/admin/responses', 'Admin::responses', ['filter' => 'auth']);
$routes->post('/admin/responses/save', 'Admin::saveResponse', ['filter' => 'auth']);
$routes->post('/admin/responses/delete', 'Admin::deleteResponse', ['filter' => 'auth']);

/*
 * Synonyms
 */
$routes->get('/admin/synonyms', 'Admin::synonyms', ['filter' => 'auth']);
$routes->post('/admin/synonyms/save', 'Admin::saveSynonym', ['filter' => 'auth']);
$routes->post('/admin/synonyms/delete', 'Admin::deleteSynonym', ['filter' => 'auth']);

/*
 * Logs
 */
$routes->get('/admin/logs', 'Admin::logs', ['filter' => 'auth']);
$routes->post('/admin/logs/delete', 'Admin::deleteLog', ['filter' => 'auth']);
