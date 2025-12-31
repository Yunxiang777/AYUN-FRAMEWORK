<?php

use Http\Middleware\LogMiddleware;

// 註冊中間件
$app->use(new LogMiddleware());

// 首頁路由
$app->get('/', 'Controllers\HomeController@index');
$app->get('/about', 'Controllers\HomeController@about');

// API 路由
$app->get('/api/users', 'Controllers\UserController@index');
$app->get('/api/users/{id}', 'Controllers\UserController@show');
$app->post('/api/users', 'Controllers\UserController@create');

// 閉包路由範例
$app->get('/hello/{name}', function ($req, $res) {
    $name = $req->param('name');
    return $res->json([
        'message' => "你好, {$name}!"
    ]);
});

$app->get('/test', function ($req, $res) {
    return $res->html('<h1>測試頁面</h1><p>這是一個測試路由</p>');
});