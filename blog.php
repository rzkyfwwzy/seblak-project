<?php
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Blog & News</title>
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
                    <li class="nav-item"><a class="nav-link active" href="blog.php">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="promotions.php">Promotions</a></li>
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
    <section class="hero bg-primary text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold">Blog & News</h1>
                    <p class="lead">Stay updated with the latest news, recipes, and stories from Seblak Mama Rafa</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Posts Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <!-- Blog Post 1 -->
                    <article class="mb-5">
                        <div class="card">
                            <img src="https://via.placeholder.com/800x400?text=Authentic+Seblak+Recipe" class="card-img-top" alt="Authentic Seblak Recipe">
                            <div class="card-body">
                                <h2 class="card-title h3">The Secret Behind Authentic Indonesian Seblak</h2>
                                <p class="text-muted"><i class="fas fa-calendar"></i> October 15, 2023</p>
                                <p class="card-text">Discover the traditional ingredients and cooking techniques that make Mama Rafa's seblak so special. From the perfect blend of spices to the art of achieving that signature crunch...</p>
                                <a href="#" class="btn btn-primary">Read More</a>
                            </div>
                        </div>
                    </article>

                    <!-- Blog Post 2 -->
                    <article class="mb-5">
                        <div class="card">
                            <img src="https://via.placeholder.com/800x400?text=New+Spicy+Variants" class="card-img-top" alt="New Spicy Variants">
                            <div class="card-body">
                                <h2 class="card-title h3">Introducing Our New Extra Spicy Seblak Variants</h2>
                                <p class="text-muted"><i class="fas fa-calendar"></i> October 10, 2023</p>
                                <p class="card-text">For those who crave the ultimate heat, we've added new variants with premium chili peppers. Learn about the sourcing and preparation of these fiery additions...</p>
                                <a href="#" class="btn btn-primary">Read More</a>
                            </div>
                        </div>
                    </article>

                    <!-- Blog Post 3 -->
                    <article class="mb-5">
                        <div class="card">
                            <img src="https://via.placeholder.com/800x400?text=Behind+the+Scenes" class="card-img-top" alt="Behind the Scenes">
                            <div class="card-body">
                                <h2 class="card-title h3">A Day in the Life at Seblak Mama Rafa Kitchen</h2>
                                <p class="text-muted"><i class="fas fa-calendar"></i> October 5, 2023</p>
                                <p class="card-text">Take a peek behind the scenes at our kitchen operations. From morning prep to evening rush, see how we maintain quality and freshness in every order...</p>
                                <a href="#" class="btn btn-primary">Read More</a>
                            </div>
                        </div>
                    </article>

                    <!-- Blog Post 4 -->
                    <article class="mb-5">
                        <div class="card">
                            <img src="https://via.placeholder.com/800x400?text=Customer+Spotlight" class="card-img-top" alt="Customer Spotlight">
                            <div class="card-body">
                                <h2 class="card-title h3">Customer Spotlight: Indonesian Food Lovers Abroad</h2>
                                <p class="text-muted"><i class="fas fa-calendar"></i> September 28, 2023</p>
                                <p class="card-text">Hear from our international customers who miss the flavors of home. Their stories inspire us to keep bringing authentic Indonesian cuisine to food lovers worldwide...</p>
                                <a href="#" class="btn btn-primary">Read More</a>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- Sidebar -->
                <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Recent Posts</h5>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><a href="#" class="text-decoration-none">The Secret Behind Authentic Indonesian Seblak</a></li>
                            <li class="list-group-item"><a href="#" class="text-decoration-none">Introducing Our New Extra Spicy Seblak Variants</a></li>
                            <li class="list-group-item"><a href="#" class="text-decoration-none">A Day in the Life at Seblak Mama Rafa Kitchen</a></li>
                            <li class="list-group-item"><a href="#" class="text-decoration-none">Customer Spotlight: Indonesian Food Lovers Abroad</a></li>
                        </ul>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5>Categories</h5>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><a href="#" class="text-decoration-none">Recipes</a></li>
                            <li class="list-group-item"><a href="#" class="text-decoration-none">News</a></li>
                            <li class="list-group-item"><a href="#" class="text-decoration-none">Behind the Scenes</a></li>
                            <li class="list-group-item"><a href="#" class="text-decoration-none">Customer Stories</a></li>
                        </ul>
                    </div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
