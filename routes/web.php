<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/filmes', function () {
  echo 'Bem-vindo a GTI Flix';
});

Route::get('/filmes/{filme}', function ($filme) {
    echo 'Acessando dados do Filmes'.$filme;
  });

Route:: view ('/conheca', 'sobre');
