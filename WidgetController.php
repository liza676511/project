<?php
namespace Controllers;

use Core\Controller;
use Models\Widget;

class WidgetController extends Controller
{
    private $widgetModel;
    
    public function __construct()
    {
        $this->widgetModel = new Widget();
    }
    
    public function admin()
    {
        $widgets = $this->widgetModel->all();
        // Используем view() вместо render()
        $this->view('widgets/admin', ['widgets' => $widgets]);
    }
    
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => $_POST['title'] ?? '',
                'branches' => $_POST['branches'] ?? '',
                'content' => $_POST['content'] ?? '',
                'link' => $_POST['link'] ?? '',
                'status' => $_POST['status'] ?? 'active',
                'sort_order' => intval($_POST['sort_order'] ?? 1)
            ];
            
            if (isset($_POST['widget_id']) && !empty($_POST['widget_id'])) {
                $this->widgetModel->update($_POST['widget_id'], $data);
                $_SESSION['success_message'] = 'Виджет успешно обновлён!';
            } else {
                $this->widgetModel->create($data);
                $_SESSION['success_message'] = 'Виджет успешно добавлен!';
            }
        }
        
        $this->redirect('widgets/admin');
    }
    
    public function delete($id)
    {
        $this->widgetModel->delete($id);
        $_SESSION['success_message'] = 'Виджет удалён!';
        $this->redirect('widgets/admin');
    }
    
    public function get($id)
    {
        $widget = $this->widgetModel->find($id);
        if ($widget) {
            $this->sendJson($widget);
        } else {
            $this->sendJson(['error' => 'Виджет не найден']);
        }
    }
    
    // Метод для отправки JSON-ответа
    protected function sendJson($data)
    {
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit();
    }
}