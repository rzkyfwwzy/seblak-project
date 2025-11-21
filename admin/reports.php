<?php
require_once '../includes/functions.php';
requireAdmin();

$conn = getDBConnection();

// Get date range for reports (default to last 30 days)
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Sales Report
$stmt = $conn->prepare("
    SELECT
        DATE(o.order_date) as date,
        COUNT(o.id) as orders_count,
        SUM(o.total_amount) as revenue,
        AVG(o.total_amount) as avg_order_value
    FROM orders o
    WHERE DATE(o.order_date) BETWEEN ? AND ?
    GROUP BY DATE(o.order_date)
    ORDER BY date DESC
");
$stmt->execute([$start_date, $end_date]);
$sales_data = $stmt->fetchAll();

// Product Performance Report
$stmt = $conn->prepare("
    SELECT
        p.name,
        p.id,
        SUM(oi.quantity) as total_sold,
        SUM(oi.quantity * oi.price) as revenue,
        COUNT(DISTINCT o.id) as orders_count
    FROM products p
    JOIN order_items oi ON p.id = oi.product_id
    JOIN orders o ON oi.order_id = o.id
    WHERE DATE(o.order_date) BETWEEN ? AND ?
    GROUP BY p.id, p.name
    ORDER BY total_sold DESC
    LIMIT 10
");
$stmt->execute([$start_date, $end_date]);
$product_performance = $stmt->fetchAll();

// Customer Report
$stmt = $conn->prepare("
    SELECT
        u.username,
        u.email,
        COUNT(o.id) as orders_count,
        SUM(o.total_amount) as total_spent,
        MAX(o.order_date) as last_order_date
    FROM users u
    LEFT JOIN orders o ON u.id = o.user_id AND DATE(o.order_date) BETWEEN ? AND ?
    WHERE u.role = 'customer'
    GROUP BY u.id, u.username, u.email
    ORDER BY total_spent DESC
    LIMIT 10
");
$stmt->execute([$start_date, $end_date]);
$top_customers = $stmt->fetchAll();

// Overall Statistics
$stmt = $conn->prepare("
    SELECT
        COUNT(DISTINCT o.id) as total_orders,
        SUM(o.total_amount) as total_revenue,
        AVG(o.total_amount) as avg_order_value,
        COUNT(DISTINCT o.user_id) as unique_customers
    FROM orders o
    WHERE DATE(o.order_date) BETWEEN ? AND ?
");
$stmt->execute([$start_date, $end_date]);
$overall_stats = $stmt->fetch();

// Category Performance
$stmt = $conn->prepare("
    SELECT
        c.name,
        COUNT(DISTINCT p.id) as products_count,
        SUM(oi.quantity) as total_sold,
        SUM(oi.quantity * oi.price) as revenue
    FROM categories c
    LEFT JOIN products p ON c.id = p.category_id AND p.is_active = 1
    LEFT JOIN order_items oi ON p.id = oi.product_id
    LEFT JOIN orders o ON oi.order_id = o.id AND DATE(o.order_date) BETWEEN ? AND ?
    GROUP BY c.id, c.name
    ORDER BY revenue DESC
");
$stmt->execute([$start_date, $end_date]);
$category_performance = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - <?php echo SITE_NAME; ?> Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="admin-sidebar">
        <div class="p-3">
            <h5 class="text-white mb-4">
                <i class="fas fa-tachometer-alt"></i> Admin Panel
            </h5>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link " href="index.php">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="products.php">
                        <i class="fas fa-box"></i> Products
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="categories.php">
                        <i class="fas fa-tags"></i> Categories
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="orders.php">
                        <i class="fas fa-shopping-cart"></i> Orders
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pages.php">
                        <i class="fas fa-shopping-cart"></i> Pages
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="customers.php">
                        <i class="fas fa-users"></i> Customers
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="reports.php">
                        <i class="fas fa-chart-bar"></i> Reports
                    </a>
                </li>
                <li class="nav-item mt-3">
                    <a class="nav-link text-danger" href="../admin/logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-chart-bar"></i> Reports & Analytics</h2>
        </div>

        <!-- Date Range Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo $start_date; ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $end_date; ?>">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Generate Report</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Overall Statistics -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $overall_stats['total_orders'] ?? 0; ?></h5>
                        <p class="card-text">Total Orders</p>
                        <small>Period: <?php echo date('M d', strtotime($start_date)); ?> - <?php echo date('M d, Y', strtotime($end_date)); ?></small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">Rp <?php echo number_format($overall_stats['total_revenue'] ?? 0, 0, ',', '.'); ?></h5>
                        <p class="card-text">Total Revenue</p>
                        <small>Average: Rp <?php echo number_format($overall_stats['avg_order_value'] ?? 0, 0, ',', '.'); ?></small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $overall_stats['unique_customers'] ?? 0; ?></h5>
                        <p class="card-text">Unique Customers</p>
                        <small>Active buyers</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo count($product_performance); ?></h5>
                        <p class="card-text">Products Sold</p>
                        <small>Top performing items</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Sales Trend -->
            <div class="col-md-8 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Sales Trend</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Orders</th>
                                        <th>Revenue</th>
                                        <th>Avg Order Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($sales_data as $data): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($data['date'])); ?></td>
                                        <td><?php echo $data['orders_count']; ?></td>
                                        <td>Rp <?php echo number_format($data['revenue'], 0, ',', '.'); ?></td>
                                        <td>Rp <?php echo number_format($data['avg_order_value'], 0, ',', '.'); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if (empty($sales_data)): ?>
                            <div class="text-center py-3">
                                <p class="text-muted">No sales data for the selected period.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Top Products -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Top Products</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($product_performance)): ?>
                            <p class="text-muted">No product sales data.</p>
                        <?php else: ?>
                            <?php foreach ($product_performance as $product): ?>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <strong><?php echo htmlspecialchars($product['name']); ?></strong><br>
                                        <small class="text-muted"><?php echo $product['total_sold']; ?> sold</small>
                                    </div>
                                    <span class="badge bg-success">Rp <?php echo number_format($product['revenue'], 0, ',', '.'); ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Top Customers -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Top Customers</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($top_customers)): ?>
                            <p class="text-muted">No customer data.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Customer</th>
                                            <th>Orders</th>
                                            <th>Total Spent</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($top_customers as $customer): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($customer['username']); ?></strong><br>
                                                <small class="text-muted"><?php echo htmlspecialchars($customer['email']); ?></small>
                                            </td>
                                            <td><?php echo $customer['orders_count']; ?></td>
                                            <td>Rp <?php echo number_format($customer['total_spent'], 0, ',', '.'); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Category Performance -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Category Performance</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($category_performance)): ?>
                            <p class="text-muted">No category data.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Category</th>
                                            <th>Products</th>
                                            <th>Sold</th>
                                            <th>Revenue</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($category_performance as $category): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($category['name']); ?></td>
                                            <td><?php echo $category['products_count']; ?></td>
                                            <td><?php echo $category['total_sold'] ?? 0; ?></td>
                                            <td>Rp <?php echo number_format($category['revenue'] ?? 0, 0, ',', '.'); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Export Options -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Export Reports</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-primary w-100" onclick="exportReport('sales')">
                            <i class="fas fa-download"></i> Export Sales
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-success w-100" onclick="exportReport('products')">
                            <i class="fas fa-download"></i> Export Products
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-info w-100" onclick="exportReport('customers')">
                            <i class="fas fa-download"></i> Export Customers
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-warning w-100" onclick="exportReport('categories')">
                            <i class="fas fa-download"></i> Export Categories
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function exportReport(type) {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            const url = `export.php?type=${type}&start_date=${startDate}&end_date=${endDate}`;
            window.open(url, '_blank');
        }
    </script>
</body>
</html>
