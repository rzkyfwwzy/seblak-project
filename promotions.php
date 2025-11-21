<?php
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Promotions & Discounts</title>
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
                    <li class="nav-item"><a class="nav-link active" href="promotions.php">Promotions</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="cart.php"><i class="fas fa-shopping-cart"></i> Cart <span id="cart-count" class="badge bg-primary">0</span></a></li>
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

    <!-- Hero Section -->
    <section class="hero bg-success text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold">Special Promotions & Discounts</h1>
                    <p class="lead">Don't miss out on our limited-time offers and exclusive deals!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Current Promotions Section -->
    <section class="promotions-section py-5">
        <div class="container">
            <div class="promotions-header text-center mb-5">
                <h2 class="display-4 fw-bold mb-3">Current Offers</h2>
                <p class="lead text-muted">Exclusive deals crafted just for you</p>
            </div>
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="promotion-card h-100">
                        <div class="promotion-card-header">
                            <div class="promotion-icon">
                                <i class="fas fa-percentage"></i>
                            </div>
                            <div class="promotion-badge">
                                <span class="badge bg-success">NEW</span>
                            </div>
                        </div>
                        <div class="promotion-card-body">
                            <h4 class="promotion-title">20% Off First Order</h4>
                            <p class="promotion-description">New customers get 20% off their first purchase! Use code <strong class="text-success">WELCOME20</strong> at checkout.</p>
                            <div class="promotion-details">
                                <div class="detail-item">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>Valid until December 31, 2023</span>
                                </div>
                            </div>
                            <div class="progress mt-3" style="height: 6px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <small class="text-muted">75% of offer remaining</small>
                        </div>
                        <div class="promotion-card-footer">
                            <a href="products.php" class="btn btn-promotion btn-success">
                                <i class="fas fa-shopping-cart me-2"></i>Shop Now
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="promotion-card h-100">
                        <div class="promotion-card-header">
                            <div class="promotion-icon">
                                <i class="fas fa-gift"></i>
                            </div>
                            <div class="promotion-badge">
                                <span class="badge bg-primary">POPULAR</span>
                            </div>
                        </div>
                        <div class="promotion-card-body">
                            <h4 class="promotion-title">Buy One Get One Free</h4>
                            <p class="promotion-description">Buy any seblak and get the second one free! Perfect for sharing with friends.</p>
                            <div class="promotion-details">
                                <div class="detail-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Valid on all regular-priced items</span>
                                </div>
                            </div>
                            <div class="promotion-highlights mt-3">
                                <span class="highlight-tag">Best Value</span>
                                <span class="highlight-tag">Share & Save</span>
                            </div>
                        </div>
                        <div class="promotion-card-footer">
                            <a href="products.php" class="btn btn-promotion btn-primary">
                                <i class="fas fa-eye me-2"></i>View Products
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 mb-4">
                        <div class="promotion-card h-100 urgent-pulse">
                            <div class="promotion-card-header">
                                <div class="promotion-icon">
                                    <i class="fas fa-fire"></i>
                                </div>
                                <div class="promotion-badge">
                                    <span class="badge bg-danger">LIMITED TIME</span>
                                </div>
                            </div>
                        <div class="promotion-card-body">
                            <h4 class="promotion-title">Spicy Week Special</h4>
                            <p class="promotion-description">All extra spicy variants are 15% off this week! For the heat lovers out there.</p>
                            <div class="promotion-details">
                                <div class="detail-item">
                                    <i class="fas fa-clock"></i>
                                    <span>Valid October 16-22, 2023</span>
                                </div>
                            </div>
                            <div class="countdown-timer mt-3" data-target="2023-10-22T23:59:59">
                                <div class="timer-item">
                                    <span class="timer-value" id="spicy-days">5</span>
                                    <span class="timer-label">Days</span>
                                </div>
                                <div class="timer-item">
                                    <span class="timer-value" id="spicy-hours">12</span>
                                    <span class="timer-label">Hours</span>
                                </div>
                                <div class="timer-item">
                                    <span class="timer-value" id="spicy-minutes">45</span>
                                    <span class="timer-label">Min</span>
                                </div>
                                <div class="timer-item">
                                    <span class="timer-value" id="spicy-seconds">30</span>
                                    <span class="timer-label">Sec</span>
                                </div>
                            </div>
                        </div>
                        <div class="promotion-card-footer">
                            <a href="products.php?category=extra-spicy" class="btn btn-promotion btn-warning">
                                <i class="fas fa-pepper-hot me-2"></i>Get Spicy
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="promotion-card h-100">
                        <div class="promotion-card-header">
                            <div class="promotion-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="promotion-badge">
                                <span class="badge bg-info">FAMILY</span>
                            </div>
                        </div>
                        <div class="promotion-card-body">
                            <h4 class="promotion-title">Family Pack Deal</h4>
                            <p class="promotion-description">Order 3 or more seblak and save 25% on the total order! Great for family gatherings.</p>
                            <div class="promotion-details">
                                <div class="detail-item">
                                    <i class="fas fa-shopping-bag"></i>
                                    <span>Minimum 3 items required</span>
                                </div>
                            </div>
                            <div class="savings-calculator mt-3">
                                <div class="savings-item">
                                    <span class="savings-label">Save up to</span>
                                    <span class="savings-amount">$15</span>
                                </div>
                            </div>
                        </div>
                        <div class="promotion-card-footer">
                            <a href="products.php" class="btn btn-promotion btn-info">
                                <i class="fas fa-users me-2"></i>Family Deals
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Promo Codes Section -->
    <section class="promo-codes-section py-5">
        <div class="container">
            <div class="promo-codes-header text-center mb-5">
                <h2 class="display-4 fw-bold mb-3">Available Promo Codes</h2>
                <p class="lead text-muted">Unlock exclusive savings with our special codes</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="promo-codes-grid">
                        <div class="promo-code-card">
                            <div class="promo-code-header">
                                <div class="promo-code-icon">
                                    <i class="fas fa-percentage"></i>
                                </div>
                                <div class="promo-code-badge">
                                    <span class="badge bg-success">NEW</span>
                                </div>
                            </div>
                            <div class="promo-code-body">
                                <div class="promo-code-value">
                                    <span class="code">WELCOME20</span>
                                    <button class="btn-copy" onclick="copyCode('WELCOME20')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                                <h5 class="promo-code-title">New Customer Welcome</h5>
                                <p class="promo-code-description">Get 20% off your first order with this special welcome discount.</p>
                                <div class="promo-code-details">
                                    <div class="detail-item">
                                        <i class="fas fa-tag"></i>
                                        <span>20% off entire order</span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span>Valid until Dec 31, 2023</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="promo-code-card">
                            <div class="promo-code-header">
                                <div class="promo-code-icon">
                                    <i class="fas fa-fire"></i>
                                </div>
                                <div class="promo-code-badge">
                                    <span class="badge bg-warning text-dark">HOT</span>
                                </div>
                            </div>
                            <div class="promo-code-body">
                                <div class="promo-code-value">
                                    <span class="code">SPICY15</span>
                                    <button class="btn-copy" onclick="copyCode('SPICY15')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                                <h5 class="promo-code-title">Spicy Week Special</h5>
                                <p class="promo-code-description">Extra spicy variants are 15% off this week only!</p>
                                <div class="promo-code-details">
                                    <div class="detail-item">
                                        <i class="fas fa-pepper-hot"></i>
                                        <span>15% off spicy items</span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-clock"></i>
                                        <span>Valid until Oct 22, 2023</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="promo-code-card">
                            <div class="promo-code-header">
                                <div class="promo-code-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="promo-code-badge">
                                    <span class="badge bg-info">FAMILY</span>
                                </div>
                            </div>
                            <div class="promo-code-body">
                                <div class="promo-code-value">
                                    <span class="code">FAMILY25</span>
                                    <button class="btn-copy" onclick="copyCode('FAMILY25')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                                <h5 class="promo-code-title">Family Pack Deal</h5>
                                <p class="promo-code-description">Save 25% when you order 3 or more items for your family.</p>
                                <div class="promo-code-details">
                                    <div class="detail-item">
                                        <i class="fas fa-shopping-bag"></i>
                                        <span>25% off 3+ items</span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span>Valid until Nov 30, 2023</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="promo-code-card">
                            <div class="promo-code-header">
                                <div class="promo-code-icon">
                                    <i class="fas fa-bolt"></i>
                                </div>
                                <div class="promo-code-badge">
                                    <span class="badge bg-danger">FLASH</span>
                                </div>
                            </div>
                            <div class="promo-code-body">
                                <div class="promo-code-value">
                                    <span class="code">FLASH10</span>
                                    <button class="btn-copy" onclick="copyCode('FLASH10')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                                <h5 class="promo-code-title">Flash Sale</h5>
                                <p class="promo-code-description">Limited time offer - 10% off your entire order!</p>
                                <div class="promo-code-details">
                                    <div class="detail-item">
                                        <i class="fas fa-percent"></i>
                                        <span>10% off entire order</span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-clock"></i>
                                        <span>Valid until Oct 20, 2023</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="promo-codes-footer text-center mt-5">
                <div class="checkout-prompt">
                    <i class="fas fa-shopping-cart fa-2x mb-3" style="color: var(--primary-color);"></i>
                    <h4>Ready to Save?</h4>
                    <p class="text-muted mb-4">Enter promo codes at checkout to apply discounts automatically.</p>
                    <a href="checkout.php" class="btn btn-checkout">
                        <i class="fas fa-credit-card me-2"></i>Go to Checkout
                    </a>
                </div>
            </div>
        </div>
    </section>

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
                        <li><a href="testimonials.php" class="text-white">Testimonials</a></li>
                        <li><a href="blog.php" class="text-white">Blog</a></li>
                        <li><a href="promotions.php" class="text-white">Promotions</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Support</h5>
                    <ul class="list-unstyled">
                        <li><a href="faq.php" class="text-white">FAQ</a></li>
                        <li><a href="terms.php" class="text-white">Terms</a></li>
                        <li><a href="privacy.php" class="text-white">Privacy</a></li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2023 <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Floating CTA Button -->
    <a href="checkout.php" class="floating-cta" title="Go to Checkout">
        <i class="fas fa-shopping-cart"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        function copyCode(code) {
            navigator.clipboard.writeText(code).then(function() {
                // Show success feedback
                const button = event.target.closest('.btn-copy');
                const originalIcon = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check"></i>';
                button.style.background = 'linear-gradient(135deg, #28a745, #20c997)';

                setTimeout(function() {
                    button.innerHTML = originalIcon;
                    button.style.background = 'linear-gradient(135deg, #ff6b35, #f7931e)';
                }, 2000);
            }).catch(function(err) {
                console.error('Failed to copy: ', err);
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = code;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);

                const button = event.target.closest('.btn-copy');
                const originalIcon = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check"></i>';
                button.style.background = 'linear-gradient(135deg, #28a745, #20c997)';

                setTimeout(function() {
                    button.innerHTML = originalIcon;
                    button.style.background = 'linear-gradient(135deg, #ff6b35, #f7931e)';
                }, 2000);
            });
        }

        // Countdown timer functionality
        function updateCountdown(targetDate, daysId, hoursId, minutesId, secondsId) {
            const target = new Date(targetDate).getTime();

            const timer = setInterval(function() {
                const now = new Date().getTime();
                const distance = target - now;

                if (distance < 0) {
                    clearInterval(timer);
                    document.getElementById(daysId).innerText = '0';
                    document.getElementById(hoursId).innerText = '0';
                    document.getElementById(minutesId).innerText = '0';
                    document.getElementById(secondsId).innerText = '0';
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                document.getElementById(daysId).innerText = days;
                document.getElementById(hoursId).innerText = hours;
                document.getElementById(minutesId).innerText = minutes;
                document.getElementById(secondsId).innerText = seconds;
            }, 1000);
        }

        // Add some interactive enhancements
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation delay to promotion cards
            const promotionCards = document.querySelectorAll('.promotion-card');
            promotionCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('animate-in');
            });

            // Add animation delay to promo code cards
            const promoCodeCards = document.querySelectorAll('.promo-code-card');
            promoCodeCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('animate-in');
            });

            // Initialize countdown timers
            updateCountdown('2023-10-22T23:59:59', 'spicy-days', 'spicy-hours', 'spicy-minutes', 'spicy-seconds');

            // Add particle effect to promotion cards on hover
            promotionCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.classList.add('card-glow');
                });
                card.addEventListener('mouseleave', function() {
                    this.classList.remove('card-glow');
                });
            });

            // Add ripple effect to buttons
            const buttons = document.querySelectorAll('.btn-promotion, .btn-copy, .btn-checkout');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    ripple.classList.add('ripple-effect');
                    this.appendChild(ripple);

                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = e.clientX - rect.left - size / 2 + 'px';
                    ripple.style.top = e.clientY - rect.top - size / 2 + 'px';

                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
        });
    </script>
</body>
</html>
