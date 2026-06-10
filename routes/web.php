<?php

use App\Core\Router;

Router::get('/user/profile', 'App\Controllers\UserController@profile');
Router::post('/user/login', 'App\Controllers\UserController@login');