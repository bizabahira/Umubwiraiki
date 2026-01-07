<?php

class Model {
    protected $db;
    protected $table;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function findAll($limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table}";
        
        if ($limit !== null) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        
        return $this->db->fetchAll($sql);
    }
    
    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        return $this->db->fetch($sql, ['id' => $id]);
    }
    
    public function findBy($field, $value) {
        $sql = "SELECT * FROM {$this->table} WHERE {$field} = :value LIMIT 1";
        return $this->db->fetch($sql, ['value' => $value]);
    }
    
    public function findAllBy($field, $value) {
        $sql = "SELECT * FROM {$this->table} WHERE {$field} = :value";
        return $this->db->fetchAll($sql, ['value' => $value]);
    }
    
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }
    
    public function update($id, $data) {
        return $this->db->update($this->table, $data, 'id = :id', ['id' => $id]);
    }
    
    public function delete($id) {
        return $this->db->delete($this->table, 'id = :id', ['id' => $id]);
    }
    
    public function count($where = '1=1', $params = []) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE {$where}";
        $result = $this->db->fetch($sql, $params);
        return $result['count'];
    }
    
    public function exists($field, $value) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE {$field} = :value";
        $result = $this->db->fetch($sql, ['value' => $value]);
        return $result['count'] > 0;
    }
}
