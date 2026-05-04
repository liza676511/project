<?php
namespace Models;

use Core\Model;

class News extends Model {
    protected $table = 'news';
    
    public function getAllWithAuthors() {
        $sql = "SELECT n.*, u.username, u.full_name 
                FROM {$this->table} n 
                LEFT JOIN users u ON n.user_id = u.id 
                ORDER BY n.created_at DESC";
        return $this->db->fetchAll($sql);
    }
    
    public function getTags() {
        $news = $this->all();
        $tags = [];
        
        foreach ($news as $item) {
            if (!empty($item['tags'])) {
                $itemTags = explode(',', $item['tags']);
                foreach ($itemTags as $tag) {
                    $tag = trim($tag);
                    if (!empty($tag)) {
                        $tags[$tag] = ($tags[$tag] ?? 0) + 1;
                    }
                }
            }
        }
        
        arsort($tags);
        return $tags;
    }
    
    public function getPopularTags($limit = 5) {
        $tags = $this->getTags();
        return array_slice($tags, 0, $limit, true);
    }
}