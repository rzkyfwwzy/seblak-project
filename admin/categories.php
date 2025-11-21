<?php
require_once '../includes/functions.php';
requireAdmin();

$conn = getDBConnection();
$message = '';
$message_type = '';

// Handle actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];

    if ($action === 'delete' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        // Check if category has products
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = ?");
        $stmt->execute([$id]);
        $product_count = $stmt->fetch()['count'];

        if ($product_count > 0) {
            $message = 'Cannot delete category with existing products. Please reassign or delete products first.';
            $message_type = 'error';
        } else {
            $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
            if ($stmt->execute([$id])) {
                $message = 'Category deleted successfully.';
                $message_type = 'success';
            } else {
                $message = 'Failed to delete category.';
                $message_type = 'error';
            }
        }
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_category'])) {
        // Add new category
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);

        // Handle image upload
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image = uploadFile($_FILES['image'], '../uploads/');
        }

        $stmt = $conn->prepare("INSERT INTO categories (name, description, image) VALUES (?, ?, ?)");
        if ($stmt->execute([$name, $description, $image])) {
            $message = 'Category added successfully.';
            $message_type = 'success';
        } else {
            $message = 'Failed to add category.';
            $message_type = 'error';
        }
    } elseif (isset($_POST['edit_category'])) {
        // Edit existing category
        $id = (int)$_POST['category_id'];
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);

        // Handle image upload
        $image_sql = '';
        $params = [$name, $description, $id];

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image = uploadFile($_FILES['image'], '../uploads/');
            if ($image) {
                $image_sql = ', image = ?';
                array_splice($params, 2, 0, $image);
            }
        }

        $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ? $image_sql WHERE id = ?");
        if ($stmt->execute($params)) {
            $message = 'Category updated successfully.';
            $message_type = 'success';
        } else {
            $message = 'Failed to update category.';
            $message_type = 'error';
        }
    }
}

// Get categories
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

$sql = "SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id AND p.is_active = 1";
$params = [];

if ($search) {
    $sql .= " WHERE c.name LIKE ? OR c.description LIKE ?";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " GROUP BY c.id ORDER BY c.name";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - <?php echo SITE_NAME; ?> Admin</title>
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
                    <a class="nav-link active" href="categories.php">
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
                    <a class="nav-link" href="reports.php">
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
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
            <div class="container-fluid">
                <span class="navbar-brand mb-0 h1">
                    <i class="fas fa-tags text-primary"></i> Manage Categories
                </span>
                <div class="d-flex align-items-center">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        <i class="fas fa-plus"></i> Add Category
                    </button>
                </div>
            </div>
        </nav>

        <div class="mb-4">
            <h2 class="mb-0">Category Management</h2>
            <small class="text-muted">Organize your products into categories</small>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- Search -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-8">
                        <input type="text" class="form-control" name="search" placeholder="Search categories..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-outline-primary w-100">Search</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Categories Grid -->
        <div class="row">
            <?php foreach ($categories as $category): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <img src="<?php echo $category['image'] ? '../uploads/' . $category['image'] : 'https://via.placeholder.com/60x60?text=' . urlencode(substr($category['name'], 0, 1)); ?>" alt="<?php echo htmlspecialchars($category['name']); ?>" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                            <div>
                                <h5 class="card-title mb-1"><?php echo htmlspecialchars($category['name']); ?></h5>
                                <small class="text-muted"><?php echo $category['product_count']; ?> products</small>
                            </div>
                        </div>

                        <p class="card-text"><?php echo htmlspecialchars(substr($category['description'], 0, 100)) . (strlen($category['description']) > 100 ? '...' : ''); ?></p>

                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Created: <?php echo date('M d, Y', strtotime($category['created_at'])); ?></small>
                            <div>
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="editCategory(<?php echo $category['id']; ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="?action=delete&id=<?php echo $category['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this category? This action cannot be undone.')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($categories)): ?>
            <div class="text-center py-5">
                <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                <h3>No categories found</h3>
                <p class="text-muted">Start by adding your first category.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                        <div class="mb-3">
                            <label for="name" class="form-label">Category Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Category Image</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data" id="editCategoryForm">
                    <div class="modal-body" id="editCategoryContent">
                        <!-- Content will be loaded dynamically -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="edit_category" class="btn btn-primary">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editCategory(categoryId) {
            fetch('../ajax/get_category.php?id=' + categoryId)
            .then(response => response.text())
            .then(data => {
                document.getElementById('editCategoryContent').innerHTML = data;
                new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html>
