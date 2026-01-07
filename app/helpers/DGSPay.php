<?php

class DGSPay {
    private $baseUrl;
    private $environment;
    private $accountNumber;
    private $clientSecret;
    private $webhookSecret;
    private $encryptionKey;
    private $accessToken;
    private $tokenExpiry;
    
    public function __construct() {
        $this->baseUrl = DGS_PAY_BASE_URL;
        $this->environment = DGS_PAY_ENVIRONMENT;
        
        if ($this->environment === 'live') {
            $this->accountNumber = DGS_PAY_LIVE_ACCOUNT;
            $this->clientSecret = DGS_PAY_LIVE_SECRET;
            $this->webhookSecret = DGS_PAY_LIVE_WEBHOOK_SECRET;
        } else {
            $this->accountNumber = DGS_PAY_TEST_ACCOUNT;
            $this->clientSecret = DGS_PAY_TEST_SECRET;
            $this->webhookSecret = DGS_PAY_TEST_WEBHOOK_SECRET;
        }
        
        $this->encryptionKey = DGS_PAY_ENCRYPTION_KEY;
    }
    
    private function getAccessToken() {
        if ($this->accessToken && $this->tokenExpiry > time()) {
            return $this->accessToken;
        }
        
        $url = $this->baseUrl . '/token/' . $this->environment;
        $data = [
            'account_number' => $this->accountNumber,
            'client_secret' => $this->clientSecret
        ];
        
        $response = $this->makeRequest($url, 'POST', $data, false);
        
        if ($response && isset($response['access_token'])) {
            $this->accessToken = $response['access_token'];
            $this->tokenExpiry = time() + ($response['expires_in'] - 60);
            return $this->accessToken;
        }
        
        throw new Exception('Failed to get access token from DGS-Pay');
    }
    
    private function makeRequest($url, $method = 'POST', $data = [], $requireAuth = true) {
        $ch = curl_init();
        
        $headers = ['Content-Type: application/json'];
        
        if ($requireAuth) {
            $token = $this->getAccessToken();
            $headers[] = 'Authorization: Bearer ' . $token;
        }
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_CUSTOMREQUEST => $method
        ]);
        
        if ($method === 'POST' && !empty($data)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        curl_close($ch);
        
        if ($error) {
            error_log("DGS-Pay API Error: " . $error);
            return false;
        }
        
        return json_decode($response, true);
    }
    
    public function initMobileMoneyPayment($data) {
        $url = $this->baseUrl . '/api/init_payment';
        
        $payload = [
            'pay_info' => [
                'amount' => $data['amount'],
                'currency' => $data['currency'] ?? 'RWF',
                'api_code' => 'PAYIN_MOBILE',
                'reference' => $data['reference'],
                'callback_url' => DGS_PAY_CALLBACK_URL,
                'description' => $data['description'] ?? 'Book purchase'
            ],
            'from' => [
                'payment_type' => 'mobile_money',
                'provider' => $data['provider'],
                'name' => $data['customer_name'],
                'email' => $data['customer_email'],
                'phone' => $data['phone'],
                'country_code' => $data['country_code'] ?? '250'
            ],
            'metadata' => $data['metadata'] ?? []
        ];
        
        if (APP_ENV === 'development') {
            $payload['simulation'] = [
                'context' => 'auth_pin',
                'response' => 'approved'
            ];
        }
        
        return $this->makeRequest($url, 'POST', $payload);
    }
    
    private function encryptCardData($plaintext) {
        if (empty($this->encryptionKey)) {
            throw new Exception('DGS-Pay encryption key not configured');
        }
        
        $key = base64_decode($this->encryptionKey);
        $iv = random_bytes(16);
        
        $ciphertext = openssl_encrypt(
            $plaintext,
            'AES-256-CBC',
            $key,
            OPENSSL_RAW_DATA,
            $iv
        );
        
        return base64_encode($iv . $ciphertext);
    }
    
    public function initCardPayment($data) {
        $url = $this->baseUrl . '/api/init_payment';
        
        $nonce = bin2hex(random_bytes(16));
        
        $payload = [
            'pay_info' => [
                'amount' => $data['amount'],
                'currency' => $data['currency'] ?? 'USD',
                'api_code' => $data['api_code'] ?? 'PAYIN_CARD_LOCAL',
                'callback_url' => DGS_PAY_CALLBACK_URL,
                'description' => $data['description'] ?? 'Book purchase'
            ],
            'from' => [
                'payment_type' => 'card',
                'provider' => $data['card_type'] ?? 'VISA',
                'name' => $data['customer_name'],
                'email' => $data['customer_email'],
                'phone' => $data['phone'],
                'country_code' => $data['country_code'] ?? '1',
                'nonce' => $nonce,
                'encrypted_card_number' => $this->encryptCardData($data['card_number']),
                'encrypted_expiry_month' => $this->encryptCardData($data['expiry_month']),
                'encrypted_expiry_year' => $this->encryptCardData($data['expiry_year']),
                'encrypted_cvv' => $this->encryptCardData($data['cvv'])
            ],
            'metadata' => $data['metadata'] ?? []
        ];
        
        if (APP_ENV === 'development') {
            $payload['simulation'] = [
                'context' => 'auth_pin',
                'response' => 'approved'
            ];
        }
        
        return $this->makeRequest($url, 'POST', $payload);
    }
    
    public function authorizePayment($chargeId, $method, $fields) {
        $url = $this->baseUrl . '/api/authorize_payment';
        
        $payload = [
            'charge_id' => $chargeId,
            'method' => $method,
            'fields' => $fields
        ];
        
        if ($method === 'pin' && isset($fields['pin'])) {
            $payload['fields']['encrypted_pin'] = $this->encryptCardData($fields['pin']);
            unset($payload['fields']['pin']);
        }
        
        return $this->makeRequest($url, 'POST', $payload);
    }
    
    public function verifyWebhook() {
        $webhookSecret = $_SERVER['HTTP_DGS_WEBHOOK_SECRET'] ?? '';
        
        if ($webhookSecret !== $this->webhookSecret) {
            http_response_code(401);
            die('Unauthorized');
        }
        
        $rawPayload = file_get_contents('php://input');
        return json_decode($rawPayload, true);
    }
    
    public function getWalletBalance($currency = null) {
        $url = $this->baseUrl . '/api/wallet';
        
        $payload = $currency 
            ? ['action' => 'balance_single', 'currency' => $currency]
            : ['action' => 'balance'];
        
        return $this->makeRequest($url, 'POST', $payload);
    }
    
    public function getTransactionStatus($reference) {
        $url = $this->baseUrl . '/api/wallet';
        
        $payload = [
            'action' => 'transaction_status',
            'reference' => $reference
        ];
        
        return $this->makeRequest($url, 'POST', $payload);
    }
    
    public function getFXRate($sourceCurrency, $destinationCurrency, $amount) {
        $url = $this->baseUrl . '/api/fx-rate';
        
        $payload = [
            'source_currency' => $sourceCurrency,
            'destination_currency' => $destinationCurrency,
            'amount' => $amount
        ];
        
        return $this->makeRequest($url, 'POST', $payload);
    }
}
