<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AppointmentController;
use App\Controllers\BookingController;
use App\Controllers\HomeController;
use App\Support\Env;
use App\Support\Response;
use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

// Validate required environment variables
$dotenv->required(['APP_NAME', 'APP_ENV', 'APP_DEBUG', 'APP_URL', 'CLINIC_NAME', 'MAX_BOOKINGS_PER_REQUEST']);
$dotenv->required('APP_DEBUG')->isBoolean();
$dotenv->required('MAX_BOOKINGS_PER_REQUEST')->isInteger();

// Configure error reporting
error_reporting(E_ALL);

if (Env::get('APP_ENV', 'prod') === 'dev' && Env::bool('APP_DEBUG', false)) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    ini_set('log_errors', '1');
} else {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', dirname(__DIR__) . '/storage/logs/php-error.log');
}

// Load config and data
$config = require dirname(__DIR__) . '/config/app.php';
$schedules = require dirname(__DIR__) . '/src/Data/schedules.php';

// Routing
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

// Home page
if ($path === '/' && $method === 'GET') {
    $controller = new HomeController();
    $data = $controller->index($config, $schedules);
    require dirname(__DIR__) . '/views/home.php';
    exit;
}

// GET /schedules
if ($path === '/schedules' && $method === 'GET') {
    (new AppointmentController())->index($schedules);
}

// HEAD /schedules
if ($path === '/schedules' && $method === 'HEAD') {
    (new AppointmentController())->head();
}

// Invalid methods for /schedules
if ($path === '/schedules' && !in_array($method, ['GET', 'HEAD'], true)) {
    Response::json(405, [
        'error' => 'Method Not Allowed'
    ], [
        'Allow' => 'GET, HEAD'
    ]);
}

// POST /bookings
if ($path === '/bookings' && $method === 'POST') {
    (new BookingController())->store($schedules, $config);
}

// OPTIONS /bookings
if ($path === '/bookings' && $method === 'OPTIONS') {
    (new BookingController())->options();
}

// Invalid methods for /bookings
if ($path === '/bookings' && !in_array($method, ['POST', 'OPTIONS'], true)) {
    Response::json(405, [
        'error' => 'Method Not Allowed'
    ], [
        'Allow' => 'POST, OPTIONS'
    ]);
}

// Health check
if ($path === '/health' && $method === 'GET') {
    Response::json(200, [
        'status' => 'ok',
        'app' => $config['app']['name'],
        'timestamp' => date('Y-m-d H:i:s')
    ]);
}

// 404 Not Found for all other paths
Response::json(404, [
    'error' => 'Not Found'
]);