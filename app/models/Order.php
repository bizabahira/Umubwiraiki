<?php

require_once __DIR__ . '/../core/Model.php';

class Order extends Model {
    protected $table = 'orders';
    
    public function createOrder($orderData) {
        return $this->create($orderData);
    }
    
    public function getByOrderNumber($orderNumber) {
        return $this->findBy('order_number', $orderNumber);
    }
    
    public function getByTransactionId($transactionId) {
        return $this->findBy('transaction_id', $transactionId);
    }
    
    public function getOrderWithItems($orderId) {
        $order = $this->findById($orderId);
        
        if (!$order) {
            return null;
        }
        
        $sql = "SELECT oi.*, b.title, b.cover_image 
                FROM order_items oi
                LEFT JOIN books b ON oi.book_id = b.id
                WHERE oi.order_id = :order_id";
        
        $order['items'] = $this->db->fetchAll($sql, ['order_id' => $orderId]);
        
        return $order;
    }
    
    public function getUserOrders($userId, $limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        
        return $this->db->fetchAll($sql, ['user_id' => $userId]);
    }
    
    public function getRecentOrders($limit = 10) {
        $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT {$limit}";
        return $this->db->fetchAll($sql);
    }
    
    public function updatePaymentStatus($orderId, $status, $transactionId = null) {
        $data = [
            'payment_status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($transactionId) {
            $data['transaction_id'] = $transactionId;
        }
        
        if ($status === 'successful') {
            $data['order_status'] = 'processing';
        } elseif ($status === 'failed') {
            $data['order_status'] = 'cancelled';
        }
        
        return $this->update($orderId, $data);
    }
    
    public function updateOrderStatus($orderId, $status) {
        return $this->update($orderId, [
            'order_status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function getStatistics() {
        $sql = "SELECT 
                COUNT(*) as total_orders,
                SUM(CASE WHEN payment_status = 'successful' THEN 1 ELSE 0 END) as successful_orders,
                SUM(CASE WHEN payment_status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
                SUM(CASE WHEN payment_status = 'failed' THEN 1 ELSE 0 END) as failed_orders,
                SUM(CASE WHEN payment_status = 'successful' THEN total_amount ELSE 0 END) as total_revenue
                FROM {$this->table}";
        
        return $this->db->fetch($sql);
    }
    
    public function getTodayStatistics() {
        $today = date('Y-m-d');
        $sql = "SELECT 
                COUNT(*) as total_orders,
                SUM(CASE WHEN payment_status = 'successful' THEN 1 ELSE 0 END) as successful_orders,
                SUM(CASE WHEN payment_status = 'successful' THEN total_amount ELSE 0 END) as total_revenue
                FROM {$this->table}
                WHERE DATE(created_at) = :today";
        
        return $this->db->fetch($sql, ['today' => $today]);
    }
    
    public function getMonthlyStatistics($year = null, $month = null) {
        if (!$year) $year = date('Y');
        if (!$month) $month = date('m');
        
        $sql = "SELECT 
                COUNT(*) as total_orders,
                SUM(CASE WHEN payment_status = 'successful' THEN 1 ELSE 0 END) as successful_orders,
                SUM(CASE WHEN payment_status = 'successful' THEN total_amount ELSE 0 END) as total_revenue
                FROM {$this->table}
                WHERE YEAR(created_at) = :year AND MONTH(created_at) = :month";
        
        return $this->db->fetch($sql, ['year' => $year, 'month' => $month]);
    }
}
