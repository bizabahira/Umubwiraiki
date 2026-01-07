<?php

require_once __DIR__ . '/../core/Model.php';

class User extends Model {
    protected $table = 'users';
    
    public function createUser($data) {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        return $this->create($data);
    }
    
    public function updateUser($id, $data) {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }
        
        return $this->update($id, $data);
    }
    
    public function findByEmail($email) {
        return $this->findBy('email', $email);
    }
    
    public function authenticate($email, $password) {
        $user = $this->findByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }
    
    public function getAllCustomers($limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} WHERE role = 'customer' ORDER BY created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        
        return $this->db->fetchAll($sql);
    }
    
    public function getUserWithOrders($userId) {
        $user = $this->findById($userId);
        
        if (!$user) {
            return null;
        }
        
        $sql = "SELECT o.*, 
                (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
                FROM orders o
                WHERE o.user_id = :user_id
                ORDER BY o.created_at DESC";
        
        $user['orders'] = $this->db->fetchAll($sql, ['user_id' => $userId]);
        
        return $user;
    }
    
    public function countCustomers() {
        return $this->count("role = 'customer'");
    }
}
