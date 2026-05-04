<?php
namespace Models;

use PDO;
use PDOException;

class Event
{
    protected $db;
    
    public function __construct()
    {
        try {
            $this->db = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                DB_USER,
                DB_PASS
            );
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Ошибка подключения к БД: " . $e->getMessage());
        }
    }
    
    public function getAllIndexed()
    {
        $stmt = $this->db->query("SELECT * FROM events");
        $events = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $events[$row['date']] = $row;
        }
        return $events;
    }
    
    public function findByDate($date)
    {
        $stmt = $this->db->prepare("SELECT * FROM events WHERE date = ?");
        $stmt->execute([$date]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function checkExists($date, $excludeId = null)
    {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT id FROM events WHERE date = ? AND id != ?");
            $stmt->execute([$date, $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM events WHERE date = ?");
            $stmt->execute([$date]);
        }
        return $stmt->fetch() !== false;
    }
    
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO events (date, is_holiday, title, description) 
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['date'],
            $data['is_holiday'] ?? 0,
            $data['title'] ?? '',
            $data['description'] ?? ''
        ]);
    }
    
    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE events SET 
                date = ?, 
                is_holiday = ?, 
                title = ?, 
                description = ? 
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['date'],
            $data['is_holiday'] ?? 0,
            $data['title'] ?? '',
            $data['description'] ?? '',
            $id
        ]);
    }
    
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM events WHERE id = ?");
        return $stmt->execute([$id]);
    }
}