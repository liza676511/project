<?php
namespace Models;

use Core\Model;

class Widget extends Model {
    protected $table = 'widgets';
    
    public function getActive() {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY sort_order ASC"
        );
    }
    
    public function getBySection($section) {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} 
             WHERE status = 'active' AND FIND_IN_SET(?, sections) 
             ORDER BY sort_order ASC",
            [$section]
        );
    }
    
    public function updateSortOrder($id, $order) {
        return $this->db->query(
            "UPDATE {$this->table} SET sort_order = ? WHERE id = ?",
            [$order, $id]
        );
    }
}