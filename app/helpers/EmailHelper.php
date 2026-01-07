<?php

class EmailHelper {
    private $mailer;
    
    public function __construct() {
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            require_once __DIR__ . '/../../vendor/PHPMailer/PHPMailer.php';
            require_once __DIR__ . '/../../vendor/PHPMailer/SMTP.php';
            require_once __DIR__ . '/../../vendor/PHPMailer/Exception.php';
        }
        
        $this->mailer = new PHPMailer\PHPMailer\PHPMailer(true);
        $this->configureSMTP();
    }
    
    private function configureSMTP() {
        $this->mailer->isSMTP();
        $this->mailer->Host = SMTP_HOST;
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = SMTP_USERNAME;
        $this->mailer->Password = SMTP_PASSWORD;
        $this->mailer->SMTPSecure = SMTP_ENCRYPTION === 'ssl' 
            ? PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS 
            : PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $this->mailer->Port = SMTP_PORT;
        $this->mailer->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $this->mailer->CharSet = 'UTF-8';
    }
    
    public function send($to, $subject, $body, $isHtml = true) {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($to);
            $this->mailer->Subject = $subject;
            $this->mailer->isHTML($isHtml);
            $this->mailer->Body = $body;
            
            if ($isHtml) {
                $this->mailer->AltBody = strip_tags($body);
            }
            
            return $this->mailer->send();
        } catch (Exception $e) {
            error_log("Email send failed: " . $this->mailer->ErrorInfo);
            return false;
        }
    }
    
    public function sendOrderConfirmation($order, $customer) {
        $subject = "Order Confirmation - Order #" . $order['order_number'];
        $body = $this->getOrderConfirmationTemplate($order, $customer);
        
        return $this->send($customer['email'], $subject, $body);
    }
    
    public function sendPaymentSuccess($order, $customer) {
        $subject = "Payment Successful - Order #" . $order['order_number'];
        $body = $this->getPaymentSuccessTemplate($order, $customer);
        
        return $this->send($customer['email'], $subject, $body);
    }
    
    public function sendPaymentFailed($order, $customer) {
        $subject = "Payment Failed - Order #" . $order['order_number'];
        $body = $this->getPaymentFailedTemplate($order, $customer);
        
        return $this->send($customer['email'], $subject, $body);
    }
    
    public function sendContactConfirmation($contactData) {
        $subject = "We received your message";
        $body = $this->getContactConfirmationTemplate($contactData);
        
        return $this->send($contactData['email'], $subject, $body);
    }
    
    public function sendAdminNotification($subject, $message) {
        $adminEmail = defined('SMTP_FROM_EMAIL') ? SMTP_FROM_EMAIL : 'admin@byukusenge.com';
        return $this->send($adminEmail, $subject, $message);
    }
    
    private function getOrderConfirmationTemplate($order, $customer) {
        $orderNumber = htmlspecialchars($order['order_number']);
        $customerName = htmlspecialchars($customer['name']);
        $totalAmount = number_format($order['total_amount'], 2);
        $currency = $order['currency'];
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #2c3e50; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
                .button { display: inline-block; padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Order Confirmation</h1>
                </div>
                <div class='content'>
                    <p>Dear {$customerName},</p>
                    <p>Thank you for your order! We have received your order and it is being processed.</p>
                    <p><strong>Order Number:</strong> {$orderNumber}</p>
                    <p><strong>Total Amount:</strong> {$totalAmount} {$currency}</p>
                    <p>You will receive another email once your payment is confirmed.</p>
                    <p>If you have any questions, please don't hesitate to contact us.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " BYUKUSENGE CLAUDINE. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    private function getPaymentSuccessTemplate($order, $customer) {
        $orderNumber = htmlspecialchars($order['order_number']);
        $customerName = htmlspecialchars($customer['name']);
        $totalAmount = number_format($order['total_amount'], 2);
        $currency = $order['currency'];
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #27ae60; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Payment Successful!</h1>
                </div>
                <div class='content'>
                    <p>Dear {$customerName},</p>
                    <p>Your payment has been successfully processed!</p>
                    <p><strong>Order Number:</strong> {$orderNumber}</p>
                    <p><strong>Amount Paid:</strong> {$totalAmount} {$currency}</p>
                    <p>Thank you for your purchase. Your order is now being prepared for delivery.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " BYUKUSENGE CLAUDINE. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    private function getPaymentFailedTemplate($order, $customer) {
        $orderNumber = htmlspecialchars($order['order_number']);
        $customerName = htmlspecialchars($customer['name']);
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #e74c3c; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Payment Failed</h1>
                </div>
                <div class='content'>
                    <p>Dear {$customerName},</p>
                    <p>Unfortunately, your payment could not be processed.</p>
                    <p><strong>Order Number:</strong> {$orderNumber}</p>
                    <p>Please try again or contact us for assistance.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " BYUKUSENGE CLAUDINE. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    private function getContactConfirmationTemplate($contactData) {
        $name = htmlspecialchars($contactData['name']);
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #3498db; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Thank You for Contacting Us</h1>
                </div>
                <div class='content'>
                    <p>Dear {$name},</p>
                    <p>Thank you for reaching out! We have received your message and will get back to you as soon as possible.</p>
                    <p>We appreciate your interest and look forward to connecting with you.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " BYUKUSENGE CLAUDINE. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
}
