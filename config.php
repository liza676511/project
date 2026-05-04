<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Запускаем сессию только один раз
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Автоматически определяем BASE_URL на основе расположения скрипта
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$baseDir = dirname($scriptDir);
define('BASE_URL', $baseDir . '/');
define('APP_PATH', __DIR__ . '/../app/');

// Константы для подключения к базе данных
define('DB_HOST', 'MySQL-8.2');
define('DB_NAME', 'profsouz_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Автозагрузка классов
spl_autoload_register(function ($class) {
    $file = APP_PATH . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});