<?php

class SMSHelper {
    private $apiUrl;
    private $apiKey;
    private $username;
    private $password;
    private $sender;
    private $dlrUrl;
    
    public function __construct() {
        $this->apiUrl = BULKSMS_API_URL;
        $this->apiKey = BULKSMS_API_KEY;
        $this->username = BULKSMS_USERNAME;
        $this->password = BULKSMS_PASSWORD;
        $this->sender = BULKSMS_SENDER;
        $this->dlrUrl = BULKSMS_DLR_URL;
    }
    
    public function send($recipients, $message) {
        if (is_array($recipients)) {
            $recipients = implode(',', $recipients);
        }
        
        $data = [
            'api_key' => $this->apiKey,
            'username' => $this->username,
            'password' => $this->password,
            'recipients' => $recipients,
            'message' => $message,
            'sender' => $this->sender,
            'dlrurl' => $this->dlrUrl
        ];
        
        return $this->makeRequest($data);
    }
    
    private function makeRequest($data) {
        $ch = curl_init();
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json']
        ]);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        curl_close($ch);
        
        if ($error) {
            error_log("BulkSMS API Error: " . $error);
            return false;
        }
        
        return json_decode($response, true);
    }
    
    public function sendOrderConfirmation($phone, $orderNumber, $amount) {
        $message = "Thank you for your order! Order #{$orderNumber} has been received. Amount: {$amount} RWF. - BYUKUSENGE CLAUDINE";
        return $this->send($phone, $message);
    }
    
    public function sendPaymentSuccess($phone, $orderNumber) {
        $message = "Payment successful! Your order #{$orderNumber} has been confirmed. Thank you for your purchase. - BYUKUSENGE CLAUDINE";
        return $this->send($phone, $message);
    }
    
    public function sendPaymentFailed($phone, $orderNumber) {
        $message = "Payment failed for order #{$orderNumber}. Please try again or contact us for assistance. - BYUKUSENGE CLAUDINE";
        return $this->send($phone, $message);
    }
    
    public function handleDLR() {
        $dnis = $_GET['dnis'] ?? '';
        $username = $_GET['username'] ?? '';
        $password = $_GET['password'] ?? '';
        $command = $_GET['command'] ?? '';
        $messageId = $_GET['dlvrMsgId'] ?? '';
        $status = $_GET['dlvrMsgStat'] ?? '';
        
        if ($command !== 'deliver') {
            return false;
        }
        
        if ($username !== $this->username || $password !== $this->password) {
            http_response_code(401);
            return false;
        }
        
        $db = Database::getInstance();
        $db->insert('sms_delivery_logs', [
            'message_id' => $messageId,
            'recipient' => $dnis,
            'status' => $status,
            'delivered_at' => date('Y-m-d H:i:s')
        ]);
        
        return true;
    }
}
