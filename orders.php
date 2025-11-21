<?php
require_once 'includes/functions.php';
requireLogin();

$conn = getDBConnection();

// Get user's orders
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT o.*, COUNT(oi.id) as item_count FROM orders o LEFT JOIN order_items oi ON o.id = oi.order_id WHERE o.user_id = ? GROUP BY o.id ORDER BY o.order_date DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

// Get order details if viewing specific order
$order_details = null;
if (isset($_GET['id'])) {
    $order_id = (int)$_GET['id'];

    // Verify order belongs to user
    $stmt = $conn->prepare("SELECT o.*, u.first_name, u.last_name, u.email, u.phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND o.user_id = ?");
    $stmt->execute([$order_id, $user_id]);
    $order_details = $stmt->fetch();

    if ($order_details) {
        // Get order items
        $stmt = $conn->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $stmt->execute([$order_id]);
        $order_details['items'] = $stmt->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-utensils"></i> <?php echo SITE_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="cart.php"><i class="fas fa-shopping-cart"></i> Cart</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                            <li><a class="dropdown-item active" href="orders.php">My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <?php if ($order_details): ?>
            <!-- Order Details View -->
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>Order #<?php echo $order_details['id']; ?></h2>
                        <a href="orders.php" class="btn btn-outline-primary">Back to Orders</a>
                    </div>

                    <!-- Order Status -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Order Status</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Status:</strong>
                                        <span class="badge bg-<?php
                                            echo $order_details['status'] === 'pending' ? 'warning' :
                                                 ($order_details['status'] === 'processing' ? 'info' :
                                                  ($order_details['status'] === 'shipped' ? 'primary' :
                                                   ($order_details['status'] === 'delivered' ? 'success' : 'danger')));
                                        ?> ms-2">
                                            <?php echo ucfirst($order_details['status']); ?>
                                        </span>
                                    </p>
                                    <p><strong>Order Date:</strong> <?php echo date('F d, Y H:i', strtotime($order_details['order_date'])); ?></p>
                                    <p><strong>Payment Status:</strong>
                                        <span class="badge bg-<?php echo $order_details['payment_status'] === 'paid' ? 'success' : 'warning'; ?>">
                                            <?php echo ucfirst($order_details['payment_status']); ?>
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6>Order Progress</h6>
                                    <div class="progress mb-3">
                                        <?php
                                        $progress = 0;
                                        switch ($order_details['status']) {
                                            case 'pending': $progress = 20; break;
                                            case 'processing': $progress = 40; break;
                                            case 'shipped': $progress = 70; break;
                                            case 'delivered': $progress = 100; break;
                                        }
                                        ?>
                                        <div class="progress-bar" role="progressbar" style="width: <?php echo $progress; ?>%" aria-valuenow="<?php echo $progress; ?>" aria-valuemin="0" aria-valuemax="100"><?php echo $progress; ?>%</div>
                                    </div>
                                    <small class="text-muted">
                                        <?php
                                        switch ($order_details['status']) {
                                            case 'pending': echo 'Your order has been received and is being processed.'; break;
                                            case 'processing': echo 'Your order is being prepared.'; break;
                                            case 'shipped': echo 'Your order has been shipped and is on its way.'; break;
                                            case 'delivered': echo 'Your order has been delivered successfully.'; break;
                                            default: echo 'Order status update pending.';
                                        }
                                        ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Order Items</h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($order_details['items'] as $item): ?>
                                <div class="row align-items-center mb-3">
                                    <div class="col-md-2">
                                        <img src="<?php echo $item['image'] ? 'uploads/' . $item['image'] : 'https://via.placeholder.com/80x80?text=No+Image'; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="img-fluid rounded">
                                    </div>
                                    <div class="col-md-6">
                                        <h6><?php echo htmlspecialchars($item['name']); ?></h6>
                                        <p class="text-muted mb-0">Quantity: <?php echo $item['quantity']; ?></p>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <p class="mb-0"><strong>Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></strong></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Shipping Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Shipping Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Shipping Address</h6>
                                    <p><?php echo nl2br(htmlspecialchars($order_details['shipping_address'])); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <h6>Customer Information</h6>
                                    <p><strong><?php echo htmlspecialchars($order_details['first_name'] . ' ' . $order_details['last_name']); ?></strong></p>
                                    <p><?php echo htmlspecialchars($order_details['email']); ?></p>
                                    <?php if ($order_details['phone']): ?>
                                        <p><?php echo htmlspecialchars($order_details['phone']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p>Subtotal: Rp <?php echo number_format($order_details['subtotal'], 0, ',', '.'); ?></p>
                                    <p>Shipping: Rp <?php echo number_format($order_details['shipping_cost'], 0, ',', '.'); ?></p>
                                    <p>Tax: Rp <?php echo number_format($order_details['tax_amount'], 0, ',', '.'); ?></p>
                                </div>
                                <div class="col-md-6 text-end">
                                    <h4>Total: Rp <?php echo number_format($order_details['total_amount'], 0, ',', '.'); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Orders List View -->
            <div class="row">
                <div class="col-12">
                    <h2 class="mb-4">My Orders</h2>

                    <?php if (empty($orders)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                            <h3>No orders yet</h3>
                            <p class="text-muted">You haven't placed any orders yet.</p>
                            <a href="products.php" class="btn btn-primary">Start Shopping</a>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($orders as $order): ?>
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <h6 class="card-title">Order #<?php echo $order['id']; ?></h6>
                                                <span class="badge bg-<?php
                                                    echo $order['status'] === 'pending' ? 'warning' :
                                                         ($order['status'] === 'processing' ? 'info' :
                                                          ($order['status'] === 'shipped' ? 'primary' :
                                                           ($order['status'] === 'delivered' ? 'success' : 'danger')));
                                                ?>">
                                                    <?php echo ucfirst($order['status']); ?>
                                                </span>
                                            </div>

                                            <p class="text-muted mb-2">
                                                <i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($order['order_date'])); ?>
                                            </p>
                                            <p class="text-muted mb-2">
                                                <i class="fas fa-box"></i> <?php echo $order['item_count']; ?> items
                                            </p>
                                            <p class="mb-3">
                                                <strong>Total: Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></strong>
                                            </p>

                                            <div class="d-flex gap-2">
                                                <a href="?id=<?php echo $order['id']; ?>" class="btn btn-outline-primary btn-sm flex-fill">
                                                    <i class="fas fa-eye"></i> View Details
                                                </a>
                                                <?php if ($order['status'] === 'delivered'): ?>
                                                    <button class="btn btn-success btn-sm" onclick="rateOrder(<?php echo $order['id']; ?>)">
                                                        <i class="fas fa-star"></i> Rate
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><?php echo SITE_NAME; ?></h5>
                    <p>Authentic Indonesian seblak made with traditional recipes and fresh ingredients.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="about.php" class="text-white">About Us</a></li>
                        <li><a href="contact.php" class="text-white">Contact</a></li>
                        <li><a href="products.php" class="text-white">Products</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Info</h5>
                    <p><i class="fas fa-phone"></i> +62 123 456 789</p>
                    <p><i class="fas fa-envelope"></i> info@seblakmamarafa.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</p>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2023 <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        function rateOrder(orderId) {
            // This would open a rating modal - for now just show alert
            alert('Rating feature coming soon!');
        }
    </script>
</body>
</html>
