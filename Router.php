<?php
namespace Core;

class Router {
    private $routes = [];
    
    public function get($path, $controller) {
        $this->routes['GET'][$path] = $controller;
    }
    
    public function post($path, $controller) {
        $this->routes['POST'][$path] = $controller;
    }
    
    public function dispatch() {
        // Получаем URI из браузера (например, /profsouz/news)
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Определяем базовую директорию проекта
        // SCRIPT_NAME обычно выглядит как /profsouz/public/index.php
        $scriptDir = dirname($_SERVER['SCRIPT_NAME']); // /profsouz/public
        $baseDir = dirname($scriptDir);                // /profsouz
        
        // Убираем базовую директорию из URI, чтобы получить чистый путь
        // /profsouz/news -> /news
        $path = str_replace($baseDir, '', $uri);
        
        // Если путь пустой или слэш, считаем что это главная страница
        if ($path === '' || $path === '/') {
            $path = '/';
        }

        $method = $_SERVER['REQUEST_METHOD'];
        
        // 1. Прямое совпадение маршрута
        if (isset($this->routes[$method][$path])) {
            $handler = $this->routes[$method][$path];
            $this->executeHandler($handler);
            return;
        }
        
        // 2. Поиск маршрутов с параметрами (например /widgets/delete/{id})
        foreach ($this->routes[$method] as $route => $handler) {
            // Преобразуем {id} в регулярное выражение
            $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[a-zA-Z0-9_-]+)', $route);
            
            if (preg_match('#^' . $pattern . '$#', $path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->executeHandler($handler, $params);
                return;
            }
        }
        
        // Если ничего не найдено — выводим 404 с диагностикой
        http_response_code(404);
        echo "<h1>404 - Страница не найдена</h1>";
        echo "<hr>";
        echo "<p><b>Диагностика:</b></p>";
        echo "<ul>";
        echo "<li>Запрашиваемый путь (очищенный): <b>" . htmlspecialchars($path) . "</b></li>";
        echo "<li>Полный URI из браузера: <b>" . htmlspecialchars($uri) . "</b></li>";
        echo "<li>Базовая директория проекта: <b>" . htmlspecialchars($baseDir) . "</b></li>";
        echo "<li>Метод запроса: <b>" . htmlspecialchars($method) . "</b></li>";
        echo "</ul>";
        echo "<p>Проверьте, что в <code>public/index.php</code> есть маршрут для этого пути.</p>";
    }
    
    private function executeHandler($handler, $params = []) {
        if (is_callable($handler)) {
            call_user_func_array($handler, $params);
        } elseif (is_array($handler)) {
            [$controller, $action] = $handler;
            if (class_exists($controller)) {
                $controllerInstance = new $controller();
                if (method_exists($controllerInstance, $action)) {
                    call_user_func_array([$controllerInstance, $action], $params);
                } else {
                    echo "Ошибка: Метод <b>$action</b> не найден в контроллере <b>$controller</b>";
                }
            } else {
                echo "Ошибка: Контроллер <b>$controller</b> не найден. Проверьте неймспейсы и автозагрузку.";
            }
        }
    }
}