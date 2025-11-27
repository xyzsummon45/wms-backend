<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->group(['prefix' => 'items'], function () use ($router) {
    $router->get('/', 'itemController@index');
    $router->post('/', 'itemController@store');
    $router->get('/{id}', 'itemController@show');
    $router->put('/{id}', 'itemController@update');
    $router->delete('/{id}', 'itemController@destroy');
});

$router->group(['prefix' => 'transaction'], function () use ($router) {
    $router->post('/', 'transactionController@process');
    $router->get('/', 'transactionController@index');
});

$router->group(['prefix' => 'rak'], function () use ($router) {
    $router->get('/', 'itemController@indexrak');
});
