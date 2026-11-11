<?php

// Front Controller - ChronoCraft Watch Store POS
declare(strict_types=1);

// Handle static files when running PHP built-in server
if (php_sapi_name() === 'cli-server') {
    $filePath = __DIR__ . '/public' . $_SERVER['REQUEST_URI'];
    if (is_file($filePath)) {
        return false;
    }
}

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/Core/helpers.php';

use App\Core\Env;
use App\Core\Request;
use App\Core\Session;

// Muat variabel environment dari .env
Env::load(__DIR__ . '/.env');

// Inisialisasi session
Session::start();

// Buat request instance
$request = new Request();

// Muat routes dan dispatch request
$router = require_once __DIR__ . '/routes/web.php';
$router->dispatch($request);
