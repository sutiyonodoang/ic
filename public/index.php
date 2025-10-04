<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\App;

// Initialize application
App::init();

// Get request URI
$uri = $_SERVER['REQUEST_URI'];

// Route the request
App::route($uri);