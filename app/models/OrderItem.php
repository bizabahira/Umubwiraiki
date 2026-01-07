<?php

require_once __DIR__ . '/../core/Model.php';

class OrderItem extends Model {
    protected $table = 'order_items';
    
    public function createOrderItem($data) {
        return $this->create($data);
    }
    
    public function getOrderItems($orderId) {
        return $this->findAllBy('order_id', $orderId);
    }
    
    public function getOrderItemsWithBooks($orderId) {
        $sql = "SELECT oi.*, b.title, b.cover_image, b.slug
                FROM {$this->table} oi
                LEFT JOIN books b ON oi.book_id = b.id
                WHERE oi.order_id = :order_id";
        
        return $this->db->fetchAll($sql, ['order_id' => $orderId]);
    }
}
