<?php
require_once __DIR__ . '/../vendor/autoload.php';

Flight::route('/', function () {
    echo '<h1>Page d’accueil - Flight MVC</h1>';
});

Flight::start();
