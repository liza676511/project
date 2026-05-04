<?php
namespace Controllers;

use Core\Controller;
use Models\Event;

class CalendarController extends Controller
{
    private $eventModel;
    
    public function __construct()
    {
        $this->eventModel = new Event();
    }
    
    // Страница просмотра календаря
    public function show()
    {
        $events = $this->eventModel->getAllIndexed();
        $this->view('calendar/view', [
            'events' => $events,
            'isEditMode' => false  // режим просмотра
        ]);
    }
    
    // Страница редактирования календаря
    public function edit()
    {
        $events = $this->eventModel->getAllIndexed();
        $selectedDate = $_GET['date'] ?? date('Y-m-d');
        $event = $this->eventModel->findByDate($selectedDate);
        
        $monthNamesRu = [
            'января', 'февраля', 'марта', 'апреля',
            'мая', 'июня', 'июля', 'августа',
            'сентября', 'октября', 'ноября', 'декабря'
        ];
        
        $dateForForm = date('j', strtotime($selectedDate)) . ' ' .
                      $monthNamesRu[date('n', strtotime($selectedDate)) - 1] . ' ' .
                      date('Y', strtotime($selectedDate));
        
        $this->view('calendar/edit', [
            'events' => $events,
            'selectedDate' => $selectedDate,
            'event' => $event,
            'dateForForm' => $dateForForm,
            'isEditMode' => true  // режим редактирования
        ]);
    }
    
    // Сохранение события
    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? 'add';
            $date = $_POST['date'] ?? '';
            $isHoliday = isset($_POST['is_holiday']) ? 1 : 0;
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            
            if (empty($date)) {
                $_SESSION['error_message'] = 'Дата не указана';
                $this->redirect('calendar/edit');
                return;
            }
            
            if ($action === 'add') {
                if (!$this->eventModel->checkExists($date)) {
                    $this->eventModel->create([
                        'date' => $date,
                        'is_holiday' => $isHoliday,
                        'title' => $title,
                        'description' => $description
                    ]);
                    $_SESSION['success_message'] = 'Событие успешно добавлено!';
                } else {
                    $_SESSION['error_message'] = 'Событие для этой даты уже существует';
                }
            } elseif ($action === 'edit' && !empty($_POST['id'])) {
                $id = intval($_POST['id']);
                $this->eventModel->update($id, [
                    'date' => $date,
                    'is_holiday' => $isHoliday,
                    'title' => $title,
                    'description' => $description
                ]);
                $_SESSION['success_message'] = 'Событие успешно обновлено!';
            }
        }
        
        $this->redirect('calendar/edit?date=' . urlencode($date ?? date('Y-m-d')));
    }
    
    // Удаление события
    public function delete($id)
    {
        $this->eventModel->delete($id);
        $_SESSION['success_message'] = 'Событие удалено!';
        $this->redirect('calendar/edit');
    }
}