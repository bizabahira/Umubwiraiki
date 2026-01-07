<?php
session_start();

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/Book.php';
require_once __DIR__ . '/../app/models/Order.php';
require_once __DIR__ . '/../app/models/OrderItem.php';
require_once __DIR__ . '/../app/models/Settings.php';
require_once __DIR__ . '/../app/helpers/Utils.php';
require_once __DIR__ . '/../app/helpers/DGSPay.php';
require_once __DIR__ . '/../app/helpers/EmailHelper.php';
require_once __DIR__ . '/../app/helpers/SMSHelper.php';

$settingsModel = new Settings();
$settings = $settingsModel->getAllSettings();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['book_id'], $_POST['format'])) {
    header('Location: /books.php');
    exit;
}

$bookId = intval($_POST['book_id']);
$format = in_array($_POST['format'], ['pdf', 'physical']) ? $_POST['format'] : null;

if (!$format) {
    Utils::setFlashMessage('error', 'Please select a format');
    header('Location: /books.php');
    exit;
}

$bookModel = new Book();
$book = $bookModel->findById($bookId);

if (!$book || $book['status'] !== 'published') {
    Utils::setFlashMessage('error', 'Book not found');
    header('Location: /books.php');
    exit;
}

$price = $format === 'pdf' ? $book['price_pdf'] : $book['price_physical'];

if ($price <= 0) {
    Utils::setFlashMessage('error', 'This format is not available');
    header('Location: /book.php?slug=' . $book['slug']);
    exit;
}

if (isset($_POST['submit_payment'])) {
    $errors = [];
    
    $customerName = trim($_POST['customer_name'] ?? '');
    $customerEmail = trim($_POST['customer_email'] ?? '');
    $customerPhone = trim($_POST['customer_phone'] ?? '');
    $paymentMethod = $_POST['payment_method'] ?? '';
    
    if (empty($customerName)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($customerEmail) || !filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    
    if (empty($customerPhone)) {
        $errors[] = 'Phone number is required';
    }
    
    if (!in_array($paymentMethod, ['mobile_money', 'card'])) {
        $errors[] = 'Please select a payment method';
    }
    
    if (empty($errors)) {
        try {
            $db = Database::getInstance();
            $db->beginTransaction();
            
            $orderNumber = Utils::generateOrderNumber();
            $reference = Utils::generateReference('BOOK');
            
            $orderData = [
                'order_number' => $orderNumber,
                'user_id' => null,
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'customer_phone' => $customerPhone,
                'total_amount' => $price,
                'currency' => DEFAULT_CURRENCY,
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
                'order_status' => 'pending',
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $orderModel = new Order();
            $orderId = $orderModel->createOrder($orderData);
            
            $orderItemData = [
                'order_id' => $orderId,
                'book_id' => $bookId,
                'book_title' => $book['title'],
                'format' => $format,
                'price' => $price,
                'quantity' => 1,
                'subtotal' => $price,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $orderItemModel = new OrderItem();
            $orderItemModel->createOrderItem($orderItemData);
            
            $dgsPay = new DGSPay();
            $paymentResponse = null;
            
            if ($paymentMethod === 'mobile_money') {
                $provider = $_POST['mobile_provider'] ?? '';
                $phone = Utils::validatePhone($customerPhone, '250');
                
                $paymentData = [
                    'amount' => $price,
                    'currency' => DEFAULT_CURRENCY,
                    'reference' => $reference,
                    'description' => 'Book purchase: ' . $book['title'],
                    'provider' => $provider,
                    'customer_name' => $customerName,
                    'customer_email' => $customerEmail,
                    'phone' => $phone,
                    'country_code' => '250',
                    'metadata' => [
                        'order_id' => $orderId,
                        'order_number' => $orderNumber,
                        'book_title' => $book['title']
                    ]
                ];
                
                $paymentResponse = $dgsPay->initMobileMoneyPayment($paymentData);
            } elseif ($paymentMethod === 'card') {
                $cardNumber = str_replace(' ', '', $_POST['card_number'] ?? '');
                $expiryMonth = $_POST['expiry_month'] ?? '';
                $expiryYear = $_POST['expiry_year'] ?? '';
                $cvv = $_POST['cvv'] ?? '';
                
                $paymentData = [
                    'amount' => $price,
                    'currency' => 'USD',
                    'customer_name' => $customerName,
                    'customer_email' => $customerEmail,
                    'phone' => $customerPhone,
                    'card_number' => $cardNumber,
                    'expiry_month' => $expiryMonth,
                    'expiry_year' => $expiryYear,
                    'cvv' => $cvv,
                    'metadata' => [
                        'order_id' => $orderId,
                        'order_number' => $orderNumber,
                        'book_title' => $book['title']
                    ]
                ];
                
                $paymentResponse = $dgsPay->initCardPayment($paymentData);
            }
            
            if ($paymentResponse && isset($paymentResponse['transaction_id'])) {
                $orderModel->update($orderId, [
                    'transaction_id' => $paymentResponse['transaction_id'],
                    'dgs_charge_id' => $paymentResponse['charge_id'] ?? $paymentResponse['transaction_id'],
                    'payment_provider' => $paymentMethod === 'mobile_money' ? ($provider ?? 'Mobile Money') : 'Card'
                ]);
                
                $_SESSION['payment_response'] = $paymentResponse;
                $_SESSION['order_id'] = $orderId;
                
                $emailHelper = new EmailHelper();
                $emailHelper->sendOrderConfirmation($orderData, ['name' => $customerName, 'email' => $customerEmail]);
                
                $db->commit();
                
                header('Location: /payment-status.php?order=' . $orderNumber);
                exit;
            } else {
                $db->rollback();
                $errors[] = 'Payment initialization failed. Please try again.';
            }
        } catch (Exception $e) {
            $db->rollback();
            error_log('Checkout error: ' . $e->getMessage());
            $errors[] = 'An error occurred. Please try again.';
        }
    }
}

$pageTitle = 'Checkout - ' . htmlspecialchars($book['title']);

include __DIR__ . '/../app/views/layouts/header.php';
?>

<section class="section">
    <div class="container checkout-container">
        <h1 style="text-align: center; margin-bottom: 2rem;">Checkout</h1>
        
        <?php if (isset($errors) && !empty($errors)): ?>
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 20px;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div>
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                    <h2 style="margin-bottom: 1.5rem;">Order Summary</h2>
                    
                    <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
                        <?php if ($book['cover_image']): ?>
                            <img src="/uploads/covers/<?php echo htmlspecialchars($book['cover_image']); ?>" 
                                 alt="<?php echo htmlspecialchars($book['title']); ?>" 
                                 style="width: 80px; height: 120px; object-fit: cover; border-radius: 5px;">
                        <?php endif; ?>
                        <div>
                            <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                            <p style="color: #666;">Format: <?php echo ucfirst($format); ?></p>
                            <p style="font-size: 1.3rem; font-weight: bold; color: #3498db;">
                                <?php echo Utils::formatCurrency($price); ?>
                            </p>
                        </div>
                    </div>
                    
                    <hr style="margin: 1.5rem 0;">
                    
                    <div style="display: flex; justify-content: space-between; font-size: 1.2rem;">
                        <strong>Total:</strong>
                        <strong style="color: #3498db;"><?php echo Utils::formatCurrency($price); ?></strong>
                    </div>
                </div>
            </div>
            
            <div>
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <h2 style="margin-bottom: 1.5rem;">Customer Information</h2>
                    
                    <form method="POST" action="" id="checkoutForm">
                        <input type="hidden" name="book_id" value="<?php echo $bookId; ?>">
                        <input type="hidden" name="format" value="<?php echo $format; ?>">
                        <input type="hidden" name="submit_payment" value="1">
                        
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="customer_name" required 
                                   value="<?php echo isset($_POST['customer_name']) ? htmlspecialchars($_POST['customer_name']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="customer_email" required 
                                   value="<?php echo isset($_POST['customer_email']) ? htmlspecialchars($_POST['customer_email']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input type="tel" name="customer_phone" required 
                                   value="<?php echo isset($_POST['customer_phone']) ? htmlspecialchars($_POST['customer_phone']) : ''; ?>"
                                   placeholder="0781234567">
                        </div>
                        
                        <h3 style="margin: 2rem 0 1rem;">Payment Method</h3>
                        
                        <div class="payment-methods">
                            <div class="payment-method" data-method="mobile_money">
                                <h4>Mobile Money</h4>
                                <p style="font-size: 0.9rem; color: #666;">MTN / Airtel</p>
                            </div>
                            <div class="payment-method" data-method="card">
                                <h4>Card Payment</h4>
                                <p style="font-size: 0.9rem; color: #666;">Visa / Mastercard</p>
                            </div>
                        </div>
                        
                        <input type="hidden" name="payment_method" id="payment_method" required>
                        
                        <div id="mobile_money_form" class="payment-form" data-method="mobile_money" style="display: none;">
                            <div class="form-group">
                                <label>Mobile Provider *</label>
                                <select name="mobile_provider" required>
                                    <option value="">Select Provider</option>
                                    <option value="MTN">MTN Rwanda</option>
                                    <option value="Airtel">Airtel Rwanda</option>
                                </select>
                            </div>
                        </div>
                        
                        <div id="card_form" class="payment-form" data-method="card" style="display: none;">
                            <div class="form-group">
                                <label>Card Number *</label>
                                <input type="text" name="card_number" maxlength="19" placeholder="1234 5678 9012 3456">
                            </div>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                                <div class="form-group">
                                    <label>Month *</label>
                                    <select name="expiry_month">
                                        <option value="">MM</option>
                                        <?php for ($i = 1; $i <= 12; $i++): ?>
                                            <option value="<?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>">
                                                <?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Year *</label>
                                    <select name="expiry_year">
                                        <option value="">YY</option>
                                        <?php for ($i = 0; $i <= 10; $i++): ?>
                                            <option value="<?php echo date('y', strtotime('+' . $i . ' years')); ?>">
                                                <?php echo date('y', strtotime('+' . $i . ' years')); ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>CVV *</label>
                                    <input type="text" name="cvv" maxlength="4" placeholder="123">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success" style="width: 100%; padding: 15px; font-size: 1.1rem; margin-top: 2rem;">
                            Complete Payment
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('.payment-method');
    const paymentForms = document.querySelectorAll('.payment-form');
    const paymentMethodInput = document.getElementById('payment_method');
    
    paymentMethods.forEach(function(method) {
        method.addEventListener('click', function() {
            paymentMethods.forEach(m => m.classList.remove('active'));
            this.classList.add('active');
            
            const selectedMethod = this.dataset.method;
            paymentMethodInput.value = selectedMethod;
            
            paymentForms.forEach(form => {
                if (form.dataset.method === selectedMethod) {
                    form.style.display = 'block';
                    form.querySelectorAll('input, select').forEach(input => {
                        if (!input.name.includes('payment_method')) {
                            input.required = true;
                        }
                    });
                } else {
                    form.style.display = 'none';
                    form.querySelectorAll('input, select').forEach(input => {
                        input.required = false;
                    });
                }
            });
        });
    });
    
    const cardNumberInput = document.querySelector('input[name="card_number"]');
    if (cardNumberInput) {
        cardNumberInput.addEventListener('input', function() {
            formatCardNumber(this);
        });
    }
});
</script>

<style>
@media (max-width: 768px) {
    .checkout-container > div {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php include __DIR__ . '/../app/views/layouts/footer.php'; ?>
