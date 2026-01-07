<?php

require_once __DIR__ . '/../core/Model.php';

class ContactMessage extends Model {
    protected $table = 'contact_messages';
    
    public function createMessage($data) {
        return $this->create($data);
    }
    
    public function getNew($limit = null) {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'new' ORDER BY created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT {$limit}";
        }
        
        return $this->db->fetchAll($sql);
    }
    
    public function markAsRead($id) {
        return $this->update($id, ['status' => 'read']);
    }
    
    public function markAsReplied($id) {
        return $this->update($id, ['status' => 'replied']);
    }
    
    public function countNew() {
        return $this->count("status = 'new'");
    }
}
