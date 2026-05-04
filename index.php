<?php
require_once __DIR__ . '/../config/config.php';

use Core\Router;
use Controllers\NewsController;
use Controllers\CalendarController;
use Controllers\WidgetController;

$router = new Router();

// Маршруты для новостей
$router->get('/news', [NewsController::class, 'index']);
$router->post('/news/store', [NewsController::class, 'store']);

// Маршруты для календаря
$router->get('/calendar/show', [CalendarController::class, 'show']);    // просмотр
$router->get('/calendar/view', [CalendarController::class, 'show']);    // алиас
$router->get('/calendar/edit', [CalendarController::class, 'edit']);    // редактирование
$router->post('/calendar/save', [CalendarController::class, 'save']);   // сохранение
$router->get('/calendar/delete/{id}', [CalendarController::class, 'delete']);

// Маршруты для виджетов
$router->get('/widgets/admin', [WidgetController::class, 'admin']);
$router->post('/widgets/store', [WidgetController::class, 'store']);
$router->get('/widgets/get/{id}', [WidgetController::class, 'get']);
$router->post('/widgets/delete/{id}', [WidgetController::class, 'delete']);

// Главная страница (перенаправление на новости)
$router->get('/', function() {
    header('Location: ' . BASE_URL . 'news');
    exit();
});

$router->dispatch();