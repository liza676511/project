<?php
namespace Core;

class Controller {
    protected function view($name, $data = []) {
        extract($data);
        
        // Захватываем вывод из view файла в переменную $content
        ob_start();
        require __DIR__ . "/../Views/{$name}.php";
        $content = ob_get_clean();
        
        // Подключаем основной layout (шаблон)
        require __DIR__ . "/../Views/layouts/main.php";
    }
    
    protected function redirect($url) {
        header("Location: " . BASE_URL . $url);
        exit();
    }
    
    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
    
    protected function back() {
        $referer = $_SERVER['HTTP_REFERER'] ?? BASE_URL;
        header("Location: " . $referer);
        exit();
    }
}