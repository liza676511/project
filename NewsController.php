<?php
namespace Controllers;

use Core\Controller;
use Models\News;
use Models\Widget;

class NewsController extends Controller {
    private $newsModel;
    private $widgetModel;
    
    public function __construct() {
        $this->newsModel = new News();
        $this->widgetModel = new Widget();
    }
    
    public function index() {
        $news = $this->newsModel->getAllWithAuthors();
        $widgets = $this->widgetModel->getActive();
        $tags = $this->newsModel->getTags();
        
        $popularTags = ['новости', 'мероприятия', 'конкурс', 'спорт', 'культура'];
        
        $this->view('news/index', [
            'news' => $news,
            'widgets' => $widgets,
            'tags' => $tags,
            'popularTags' => $popularTags
        ]);
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $tags = trim($_POST['tags'] ?? '');
            
            if (!empty($title) && !empty($content)) {
                $this->newsModel->create([
                    'title' => $title,
                    'content' => $content,
                    'tags' => $tags,
                    'user_id' => $_SESSION['user_id'] ?? 1,
                    'is_published' => 1,
                    'views' => 0
                ]);
                
                $_SESSION['success_message'] = 'Новость успешно добавлена!';
            } else {
                $_SESSION['error_message'] = 'Заполните обязательные поля';
            }
        }
        
        $this->redirect('news');
    }
    
    public function filterByTag($tag) {
        $news = $this->newsModel->getAllWithAuthors();
        $widgets = $this->widgetModel->getActive();
        $tags = $this->newsModel->getTags();
        $popularTags = ['новости', 'мероприятия', 'конкурс', 'спорт', 'культура'];
        
        // Фильтрация новостей по тегу
        $filteredNews = array_filter($news, function($item) use ($tag) {
            $newsTags = explode(',', $item['tags'] ?? '');
            return in_array(trim($tag), array_map('trim', $newsTags));
        });
        
        $this->view('news/index', [
            'news' => $filteredNews,
            'widgets' => $widgets,
            'tags' => $tags,
            'popularTags' => $popularTags,
            'activeTag' => $tag
        ]);
    }
}