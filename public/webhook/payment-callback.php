<?php

require_once __DIR__ . '/../../app/config/config.php';
require_once __DIR__ . '/../../app/core/Database.php';
require_once __DIR__ . '/../../app/core/Model.php';
require_once __DIR__ . '/../../app/models/Order.php';
require_once __DIR__ . '/../../app/models/OrderItem.php';
require_once __DIR__ . '/../../app/helpers/DGSPay.php';
require_once __DIR__ . '/../../app/helpers/EmailHelper.php';
require_once __DIR__ . '/../../app/helpers/SMSHelper.php';

$dgsPay = new DGSPay();
$webhookData = $dgsPay->verifyWebhook();

if (!$webhookData) {
    http_response_code(401);
    exit('Unauthorized');
}

$transactionId = $webhookData['transaction_id'] ?? null;
$status = $webhookData['status'] ?? null;
$reference = $webhookData['reference'] ?? null;

if (!$transactionId || !$status) {
    http_response_code(400);
    exit('Invalid webhook data');
}

try {
    $orderModel = new Order();
    $order = $orderModel->getByTransactionId($transactionId);
    
    if (!$order) {
        error_log("Webhook: Order not found for transaction ID: {$transactionId}");
        http_response_code(404);
        exit('Order not found');
    }
    
    $newStatus = '';
    if (in_array($status, ['successful', 'success', 'completed'])) {
        $newStatus = 'successful';
    } elseif ($status === 'pending') {
        $newStatus = 'pending';
    } else {
        $newStatus = 'failed';
    }
    
    if ($order['payment_status'] !== $newStatus) {
        $orderModel->updatePaymentStatus($order['id'], $newStatus, $transactionId);
        
        $db = Database::getInstance();
        $db->insert('payment_logs', [
            'order_id' => $order['id'],
            'transaction_id' => $transactionId,
            'payment_method' => $order['payment_method'],
            'amount' => $webhookData['amount'] ?? $order['total_amount'],
            'currency' => $webhookData['currency'] ?? $order['currency'],
            'status' => $newStatus,
            'request_data' => null,
            'response_data' => json_encode($webhookData),
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $customerData = [
            'name' => $order['customer_name'],
            'email' => $order['customer_email']
        ];
        
        $emailHelper = new EmailHelper();
        
        if ($newStatus === 'successful') {
            $emailHelper->sendPaymentSuccess($order, $customerData);
            
            $smsHelper = new SMSHelper();
            $smsHelper->sendPaymentSuccess($order['customer_phone'], $order['order_number']);
        } elseif ($newStatus === 'failed') {
            $emailHelper->sendPaymentFailed($order, $customerData);
            
            $smsHelper = new SMSHelper();
            $smsHelper->sendPaymentFailed($order['customer_phone'], $order['order_number']);
        }
        
        error_log("Webhook processed: Order #{$order['order_number']}, Status: {$newStatus}");
    }
    
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'Webhook processed']);
    
} catch (Exception $e) {
    error_log("Webhook error: " . $e->getMessage());
    http_response_code(500);
    exit('Internal server error');
}
