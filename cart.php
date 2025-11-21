<?php
require_once 'includes/functions.php';
requireLogin();

$cart_items = getCartItems();
$cart_total = getCartTotal();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - <?php echo SITE_NAME; ?></title>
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
                    <li class="nav-item"><a class="nav-link active" href="cart.php"><i class="fas fa-shopping-cart"></i> Cart <span id="cart-count" class="badge bg-primary"><?php echo count($cart_items); ?></span></a></li>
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
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Cart Hero -->
    <section class="cart-hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Your Shopping Cart</h1>
                <p class="hero-subtitle">Review your delicious seblak selections and proceed to checkout</p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <i class="fas fa-shopping-cart"></i>
                        <span><?php echo count($cart_items); ?> Items</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-utensils"></i>
                        <span>Authentic Seblak</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-truck"></i>
                        <span>Fast Delivery</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
        <?php if (empty($cart_items)): ?>
            <!-- Empty Cart -->
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
                <h2>Your cart is empty</h2>
                <p class="text-muted mb-4">Looks like you haven't added any items to your cart yet.</p>
                <a href="products.php" class="btn btn-primary btn-lg">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Cart Items (<?php echo count($cart_items); ?>)</h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <img src="<?php echo $item['product']['image'] ? UPLOAD_DIR . $item['product']['image'] : 'https://via.placeholder.com/40x40?text=' . urlencode($item['product']['name']); ?>" class="rounded" style="width: 40px; height: 40px; object-fit: cover;" alt="<?php echo htmlspecialchars($item['product']['name']); ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <h6><?php echo htmlspecialchars($item['product']['name']); ?></h6>
                                        <p class="text-muted mb-0">Rp <?php echo number_format($item['product']['price'], 0, ',', '.'); ?> each</p>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <button class="btn btn-outline-secondary btn-sm" type="button" onclick="updateQuantity(<?php echo $item['product']['id']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                                            <input type="number" class="form-control form-control-sm text-center quantity-input" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['product']['stock_quantity']; ?>" data-product-id="<?php echo $item['product']['id']; ?>">
                                            <button class="btn btn-outline-secondary btn-sm" type="button" onclick="updateQuantity(<?php echo $item['product']['id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <strong>Rp <?php echo number_format($item['product']['price'] * $item['quantity'], 0, ',', '.'); ?></strong>
                                    </div>
                                    <div class="col-md-1">
                                        <button class="btn btn-outline-danger btn-sm remove-from-cart" data-product-id="<?php echo $item['product']['id']; ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="mt-3">
                        <a href="products.php" class="btn btn-outline-primary">Continue Shopping</a>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal (<?php echo count($cart_items); ?> items)</span>
                                <span>Rp <?php echo number_format($cart_total, 0, ',', '.'); ?></span>
                            </div>

                            <?php
                            $shipping = $cart_total >= 100000 ? 0 : 15000;
                            $tax = $cart_total * 0.1; // 10% tax
                            $total = $cart_total + $shipping + $tax;
                            ?>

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
                                <strong class="cart-total">Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
                            </div>

                            <?php if (!isLoggedIn()): ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle"></i> Please <a href="login.php">login</a> or <a href="register.php">register</a> to proceed with checkout.
                                </div>
                            <?php endif; ?>

                            <a href="<?php echo isLoggedIn() ? 'checkout.php' : 'login.php'; ?>" class="btn btn-primary btn-lg w-100 <?php echo !isLoggedIn() ? 'disabled' : ''; ?>">
                                <i class="fas fa-credit-card"></i> Proceed to Checkout
                            </a>

                            <div class="mt-3 text-center">
                                <small class="text-muted">Free shipping on orders over Rp 100,000</small>
                            </div>
                        </div>
                    </div>

                    <!-- Promo Code -->
                    <div class="card mt-3">
                        <div class="card-header">
                            <h6 class="mb-0">Have a Promo Code?</h6>
                        </div>
                        <div class="card-body">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Enter promo code">
                                <button class="btn btn-outline-primary" type="button">Apply</button>
                            </div>
                        </div>
                    </div>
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
        function updateQuantity(productId, newQuantity) {
            if (newQuantity < 1) return;
            updateCartItem(productId, newQuantity);
        }
    </script>
</body>
</html>
