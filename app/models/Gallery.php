<?php

require_once __DIR__ . '/../core/Model.php';

class Gallery extends Model {
    protected $table = 'gallery';
    
    public function getAllActive($limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY display_order ASC, created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        
        return $this->db->fetchAll($sql);
    }
    
    public function getByCategory($category, $limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} WHERE category = :category AND status = 'active' ORDER BY display_order ASC, created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        
        return $this->db->fetchAll($sql, ['category' => $category]);
    }
    
    public function countActive() {
        return $this->count("status = 'active'");
    }
    
    public function updateDisplayOrder($id, $order) {
        return $this->update($id, ['display_order' => $order]);
    }
}
