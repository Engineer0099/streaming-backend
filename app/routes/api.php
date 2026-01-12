<?php

require_once __DIR__ . '/../core/Router.php';

$router = new Router();

/* AUTH ROUTES */
$router->post('/api/register', 'AuthController@register');
$router->post('/api/login', 'AuthController@login');

/* VIDEO ROUTES */
$router->get('/api/videos', 'VideoController@index');
$router->post('/api/videos', 'VideoController@store');
$router->get('/api/video', 'VideoController@show');
$router->delete('/api/video', 'VideoController@delete');
$router->put('/api/video', 'VideoController@update');
$router->get('/api/video/views', 'VideoController@Views');

/* USER ROUTES */
$router->get('/api/users', 'UserController@index');
$router->get('/api/user', 'UserController@show');
$router->get('/api/profile', 'UserController@profile');
$router->put('/api/profile', 'UserController@update');
$router->delete('/api/profile', 'UserController@delete');