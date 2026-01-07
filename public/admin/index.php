<?php
session_start();

require_once __DIR__ . '/../../app/config/config.php';
require_once __DIR__ . '/../../app/core/Database.php';
require_once __DIR__ . '/../../app/core/Model.php';
require_once __DIR__ . '/../../app/models/Order.php';
require_once __DIR__ . '/../../app/models/Book.php';
require_once __DIR__ . '/../../app/models/User.php';
require_once __DIR__ . '/../../app/helpers/Utils.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: /admin/login.php');
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: /admin/login.php');
    exit;
}

$orderModel = new Order();
$bookModel = new Book();
$userModel = new User();

$stats = $orderModel->getStatistics();
$todayStats = $orderModel->getTodayStatistics();
$recentOrders = $orderModel->getRecentOrders(10);

$totalBooks = $bookModel->count();
$totalCustomers = $userModel->countCustomers();

$pageTitle = 'Admin Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        body {
            display: flex;
            min-height: 100vh;
        }
        
        .admin-sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            padding: 2rem 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        
        .admin-sidebar h2 {
            padding: 0 1.5rem;
            margin-bottom: 2rem;
            font-size: 1.3rem;
        }
        
        .admin-sidebar ul {
            list-style: none;
        }
        
        .admin-sidebar a {
            display: block;
            padding: 1rem 1.5rem;
            color: white;
            text-decoration: none;
            transition: background 0.3s;
        }
        
        .admin-sidebar a:hover {
            background: #34495e;
        }
        
        .admin-sidebar a.active {
            background: #3498db;
        }
        
        .admin-content {
            flex: 1;
            margin-left: 250px;
            padding: 2rem;
            background: #f8f9fa;
        }
        
        .admin-header {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .stat-card h3 {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        
        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .table-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            text-align: left;
            padding: 1rem;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .status-successful {
            background: #d4edda;
            color: #155724;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-failed {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <aside class="admin-sidebar">
        <h2>BYUKUSENGE Admin</h2>
        <ul>
            <li><a href="/admin/" class="active">Dashboard</a></li>
            <li><a href="/admin/books.php">Books</a></li>
            <li><a href="/admin/orders.php">Orders</a></li>
            <li><a href="/admin/customers.php">Customers</a></li>
            <li><a href="/admin/news.php">News</a></li>
            <li><a href="/admin/gallery.php">Gallery</a></li>
            <li><a href="/admin/settings.php">Settings</a></li>
            <li><a href="/?logout=1">Logout</a></li>
        </ul>
        <div style="padding: 1.5rem; border-top: 1px solid #34495e; margin-top: 2rem;">
            <a href="/" target="_blank" class="btn btn-primary" style="width: 100%; text-align: center;">View Website</a>
        </div>
    </aside>
    
    <main class="admin-content">
        <div class="admin-header">
            <h1>Dashboard</h1>
            <div>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
                <a href="?logout=1" class="btn" style="margin-left: 1rem;">Logout</a>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Revenue</h3>
                <div class="stat-value" style="color: #27ae60;">
                    <?php echo Utils::formatCurrency($stats['total_revenue'] ?? 0); ?>
                </div>
                <p style="color: #666; font-size: 0.9rem; margin-top: 0.5rem;">
                    <?php echo $stats['successful_orders'] ?? 0; ?> successful orders
                </p>
            </div>
            
            <div class="stat-card">
                <h3>Today's Revenue</h3>
                <div class="stat-value" style="color: #3498db;">
                    <?php echo Utils::formatCurrency($todayStats['total_revenue'] ?? 0); ?>
                </div>
                <p style="color: #666; font-size: 0.9rem; margin-top: 0.5rem;">
                    <?php echo $todayStats['successful_orders'] ?? 0; ?> orders today
                </p>
            </div>
            
            <div class="stat-card">
                <h3>Total Orders</h3>
                <div class="stat-value" style="color: #9b59b6;">
                    <?php echo $stats['total_orders'] ?? 0; ?>
                </div>
                <p style="color: #666; font-size: 0.9rem; margin-top: 0.5rem;">
                    <?php echo $stats['pending_orders'] ?? 0; ?> pending
                </p>
            </div>
            
            <div class="stat-card">
                <h3>Total Books</h3>
                <div class="stat-value" style="color: #e74c3c;">
                    <?php echo $totalBooks; ?>
                </div>
            </div>
            
            <div class="stat-card">
                <h3>Total Customers</h3>
                <div class="stat-value" style="color: #f39c12;">
                    <?php echo $totalCustomers; ?>
                </div>
            </div>
        </div>
        
        <div class="table-container">
            <h2 style="margin-bottom: 1.5rem;">Recent Orders</h2>
            
            <?php if (!empty($recentOrders)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Payment Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                <td><?php echo Utils::formatCurrency($order['total_amount'], $order['currency']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $order['payment_status']; ?>">
                                        <?php echo ucfirst($order['payment_status']); ?>
                                    </span>
                                </td>
                                <td><?php echo Utils::formatDate($order['created_at']); ?></td>
                                <td>
                                    <a href="/admin/order-details.php?id=<?php echo $order['id']; ?>" class="btn" style="padding: 5px 15px; font-size: 0.9rem;">View</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="/admin/orders.php" class="btn btn-primary">View All Orders</a>
                </div>
            <?php else: ?>
                <p style="text-align: center; color: #666; padding: 2rem 0;">No orders yet.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
