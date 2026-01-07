<?php
session_start();

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/Order.php';
require_once __DIR__ . '/../app/models/Settings.php';
require_once __DIR__ . '/../app/helpers/Utils.php';

$settingsModel = new Settings();
$settings = $settingsModel->getAllSettings();

$orderNumber = isset($_GET['order']) ? trim($_GET['order']) : '';

if (empty($orderNumber)) {
    header('Location: /books.php');
    exit;
}

$orderModel = new Order();
$order = $orderModel->getByOrderNumber($orderNumber);

if (!$order) {
    Utils::setFlashMessage('error', 'Order not found');
    header('Location: /books.php');
    exit;
}

$pageTitle = 'Payment Status - Order #' . htmlspecialchars($orderNumber);

include __DIR__ . '/../app/views/layouts/header.php';
?>

<section class="section">
    <div class="container">
        <div style="max-width: 600px; margin: 0 auto; text-align: center;">
            <?php if ($order['payment_status'] === 'successful'): ?>
                <div style="background: #d4edda; color: #155724; padding: 3rem; border-radius: 10px; margin-bottom: 2rem;">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">✓</div>
                    <h1 style="color: #155724; margin-bottom: 1rem;">Payment Successful!</h1>
                    <p style="font-size: 1.1rem;">Thank you for your purchase.</p>
                </div>
                
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: left;">
                    <h2 style="margin-bottom: 1.5rem; text-align: center;">Order Details</h2>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong>Order Number:</strong> <?php echo htmlspecialchars($order['order_number']); ?>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong>Amount:</strong> <?php echo Utils::formatCurrency($order['total_amount'], $order['currency']); ?>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong>Payment Method:</strong> <?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong>Status:</strong> 
                        <span style="color: #27ae60; font-weight: bold;">
                            <?php echo ucfirst($order['payment_status']); ?>
                        </span>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong>Date:</strong> <?php echo Utils::formatDateTime($order['created_at']); ?>
                    </div>
                </div>
                
                <div style="margin-top: 2rem;">
                    <p style="color: #666; margin-bottom: 1rem;">
                        A confirmation email has been sent to <strong><?php echo htmlspecialchars($order['customer_email']); ?></strong>
                    </p>
                    <a href="/books.php" class="btn btn-primary">Continue Shopping</a>
                </div>
                
            <?php elseif ($order['payment_status'] === 'pending'): ?>
                <div style="background: #fff3cd; color: #856404; padding: 3rem; border-radius: 10px; margin-bottom: 2rem;">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">⏳</div>
                    <h1 style="color: #856404; margin-bottom: 1rem;">Payment Pending</h1>
                    <p style="font-size: 1.1rem;">Please complete the payment on your mobile device.</p>
                </div>
                
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: left;">
                    <h2 style="margin-bottom: 1.5rem; text-align: center;">Order Details</h2>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong>Order Number:</strong> <?php echo htmlspecialchars($order['order_number']); ?>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong>Amount:</strong> <?php echo Utils::formatCurrency($order['total_amount'], $order['currency']); ?>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong>Status:</strong> 
                        <span style="color: #f39c12; font-weight: bold;">
                            <?php echo ucfirst($order['payment_status']); ?>
                        </span>
                    </div>
                    
                    <?php if ($order['payment_method'] === 'mobile_money'): ?>
                        <div style="margin-top: 2rem; padding: 1rem; background: #f8f9fa; border-radius: 5px;">
                            <p><strong>Instructions:</strong></p>
                            <ol style="margin: 0; padding-left: 20px; text-align: left;">
                                <li>Check your mobile phone for a payment request</li>
                                <li>Enter your mobile money PIN to authorize the payment</li>
                                <li>You will receive a confirmation SMS once payment is complete</li>
                            </ol>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div style="margin-top: 2rem;">
                    <button onclick="location.reload()" class="btn btn-primary">Refresh Status</button>
                </div>
                
            <?php else: ?>
                <div style="background: #f8d7da; color: #721c24; padding: 3rem; border-radius: 10px; margin-bottom: 2rem;">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">✗</div>
                    <h1 style="color: #721c24; margin-bottom: 1rem;">Payment Failed</h1>
                    <p style="font-size: 1.1rem;">Unfortunately, your payment could not be processed.</p>
                </div>
                
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: left;">
                    <div style="margin-bottom: 1rem;">
                        <strong>Order Number:</strong> <?php echo htmlspecialchars($order['order_number']); ?>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong>Status:</strong> 
                        <span style="color: #e74c3c; font-weight: bold;">
                            <?php echo ucfirst($order['payment_status']); ?>
                        </span>
                    </div>
                </div>
                
                <div style="margin-top: 2rem;">
                    <p style="color: #666; margin-bottom: 1rem;">
                        Please try again or contact us for assistance.
                    </p>
                    <a href="/books.php" class="btn btn-primary">Try Again</a>
                    <a href="/contact.php" class="btn">Contact Support</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if ($order['payment_status'] === 'pending'): ?>
<script>
setTimeout(function() {
    location.reload();
}, 10000);
</script>
<?php endif; ?>

<?php include __DIR__ . '/../app/views/layouts/footer.php'; ?>
