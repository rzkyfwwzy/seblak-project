<?php
require_once 'includes/functions.php';
requireLogin();

$cart_items = getCartItems();
$cart_total = getCartTotal();

if (empty($cart_items)) {
    header('Location: cart.php');
    exit();
}

$errors = [];
$success = '';

// Define promo codes
$promo_codes = [
    'WELCOME20' => ['discount' => 0.20, 'type' => 'percentage', 'description' => '20% off first order'],
    'SPICY15' => ['discount' => 0.15, 'type' => 'percentage', 'description' => '15% off spicy items'],
    'FAMILY25' => ['discount' => 0.25, 'type' => 'percentage', 'description' => '25% off 3+ items'],
    'FLASH10' => ['discount' => 0.10, 'type' => 'percentage', 'description' => '10% off limited time']
];

$promo_code = sanitize($_POST['promo_code'] ?? '');
$discount = 0;
$promo_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    }

    $shipping_address = sanitize($_POST['shipping_address'] ?? '');
    $payment_method = sanitize($_POST['payment_method'] ?? '');

    if (empty($shipping_address) || empty($payment_method)) {
        $errors[] = 'Please fill in all required fields.';
    }

    // Check promo code
    if (!empty($promo_code)) {
        if (isset($promo_codes[$promo_code])) {
            $promo = $promo_codes[$promo_code];
            if ($promo['type'] === 'percentage') {
                $discount = $cart_total * $promo['discount'];
            }
            $promo_message = 'Promo code applied: ' . $promo['description'];
        } else {
            $errors[] = 'Invalid promo code.';
        }
    }

    if (empty($errors)) {
        $conn = getDBConnection();

        // Calculate totals
        $subtotal = $cart_total;
        $shipping = $subtotal >= 100000 ? 0 : 15000;
        $tax = ($subtotal - $discount) * 0.1;
        $total = $subtotal - $discount + $shipping + $tax;

        try {
            $conn->beginTransaction();

            // Create order
            $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, payment_method) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $total, $shipping_address, $payment_method]);
            $order_id = $conn->lastInsertId();

            // Add order items
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($cart_items as $item) {
                $stmt->execute([$order_id, $item['product']['id'], $item['quantity'], $item['product']['price']]);

                // Update product stock
                $update_stmt = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
                $update_stmt->execute([$item['quantity'], $item['product']['id']]);
            }

            $conn->commit();

            // Clear cart
            clearCart();

            // Redirect to order confirmation
            header('Location: order_confirmation.php?id=' . $order_id);
            exit();

        } catch (Exception $e) {
            $conn->rollBack();
            $errors[] = 'Order processing failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?php echo SITE_NAME; ?></title>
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
                    <li class="nav-item"><a class="nav-link" href="testimonials.php">Testimonials</a></li>
                    <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="promotions.php">Promotions</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="cart.php"><i class="fas fa-shopping-cart"></i> Cart <span id="cart-count" class="badge bg-primary"><?php echo count($cart_items); ?></span></a></li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                                <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="bg-primary text-white py-4">
        <div class="container">
            <h1>Checkout</h1>
            <p>Complete your order</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="row">
            <!-- Checkout Form -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Shipping & Payment Information</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                            <h6 class="mb-3">Promo Code</h6>
                            <div class="mb-3">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="promo_code" name="promo_code" placeholder="Enter promo code (optional)" value="<?php echo htmlspecialchars($promo_code); ?>">
                                    <button type="button" class="btn btn-outline-secondary" onclick="applyPromoCode()">Apply</button>
                                </div>
                                <?php if (!empty($promo_message)): ?>
                                    <div class="text-success mt-1"><i class="fas fa-check"></i> <?php echo htmlspecialchars($promo_message); ?></div>
                                <?php endif; ?>
                                <small class="text-muted">Check our <a href="promotions.php" target="_blank">promotions page</a> for available codes</small>
                            </div>

                            <h6 class="mb-3">Shipping Address</h6>
                            <div class="mb-3">
                                <textarea class="form-control" id="shipping_address" name="shipping_address" rows="4" placeholder="Enter your complete shipping address" required><?php echo htmlspecialchars($_POST['shipping_address'] ?? ''); ?></textarea>
                            </div>

                            <h6 class="mb-3">Payment Method</h6>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="cod" value="Cash on Delivery" required <?php echo ($_POST['payment_method'] ?? '') === 'Cash on Delivery' ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="cod">
                                        <i class="fas fa-money-bill-wave"></i> Cash on Delivery
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="bank_transfer" value="Bank Transfer" <?php echo ($_POST['payment_method'] ?? '') === 'Bank Transfer' ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="bank_transfer">
                                        <i class="fas fa-university"></i> Bank Transfer
                                    </label>
                                </div>
                            </div>

                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle"></i> Order Notes</h6>
                                <ul class="mb-0">
                                    <li>Free delivery for orders above Rp 100,000</li>
                                    <li>Processing time: 1-2 business days</li>
                                    <li>Delivery time: 2-5 business days</li>
                                </ul>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-credit-card"></i> Place Order
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $subtotal = $cart_total;
                        $shipping = $subtotal >= 100000 ? 0 : 15000;
                        $tax = $subtotal * 0.1;
                        $total = $subtotal + $shipping + $tax;
                        ?>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal (<?php echo count($cart_items); ?> items)</span>
                            <span>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></span>
                        </div>

                        <?php if ($discount > 0): ?>
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Discount (<?php echo htmlspecialchars($promo_code); ?>)</span>
                            <span>-Rp <?php echo number_format($discount, 0, ',', '.'); ?></span>
                        </div>
                        <?php endif; ?>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span><?php echo $shipping == 0 ? 'Free' : 'Rp ' . number_format($shipping, 0, ',', '.'); ?></span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax (10%)</span>
                            <span>Rp <?php echo number_format($tax, 0, ',', '.'); ?></span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total</strong>
                            <strong class="text-primary">Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
                        </div>

                        <h6>Items in Cart:</h6>
                        <div class="small">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="d-flex justify-content-between mb-1">
                                    <span><?php echo htmlspecialchars($item['product']['name']); ?> (x<?php echo $item['quantity']; ?>)</span>
                                    <span>Rp <?php echo number_format($item['product']['price'] * $item['quantity'], 0, ',', '.'); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="cart.php" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-arrow-left"></i> Back to Cart
                    </a>
                </div>
            </div>
        </div>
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
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="faq.php" class="text-white">Faq</a></li>
                        <li><a href="terms.php" class="text-white">Terms</a></li>
                        <li><a href="privacy.php" class="text-white">Privacy</a></li>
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
        function applyPromoCode() {
            const promoInput = document.getElementById('promo_code');
            if (promoInput.value.trim() === '') {
                alert('Please enter a promo code');
                return;
            }
            // Submit the form to apply the promo code
            document.querySelector('form').submit();
        }
    </script>
</body>
</html>
