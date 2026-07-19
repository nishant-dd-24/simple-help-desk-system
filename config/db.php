<?php

$envFile = dirname(__DIR__) . '/.env';

if (!file_exists($envFile)) {
    die('.env file not found.');
}

$env = parse_ini_file($envFile);

if ($env === false) {
    die('Unable to parse .env');
}

$required = [
    'DB_HOST',
    'DB_NAME',
    'DB_USER',
    'DB_PASSWORD',
    'DB_CHARSET'
];

foreach ($required as $key) {
    if (!isset($env[$key])) {
        die("Missing environment variable: {$key}");
    }
}

session_set_cookie_params([
    'httponly' => true,
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $dsn = "mysql:host=" . $env['DB_HOST'] . ";dbname=" . $env['DB_NAME'] . ";charset=" . $env['DB_CHARSET'];

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new PDO($dsn, $env['DB_USER'], $env['DB_PASSWORD'], $options);

} catch (PDOException $e) {
    error_log("Database Connection Failure: " . $e->getMessage());

    http_response_code(500);
    exit('Internal Server Error');
}
