<?php
require_once '../includes/functions.php';
requireAdmin();
$conn = getDBConnection();

// --- Jika admin klik edit halaman (terms/privacy) ---
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM pages WHERE id = ?");
    $stmt->execute([$id]);
    $page = $stmt->fetch();

    // Jika form disubmit
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = $_POST['title'];
        $content = $_POST['content'];

        $update = $conn->prepare("UPDATE pages SET title=?, content=?, updated_at=NOW() WHERE id=?");
        $update->execute([$title, $content, $id]);

        header("Location: pages.php?success=1");
        exit;
    }
} else {
    $pages = $conn->query("SELECT * FROM pages ORDER BY id ASC")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manage Pages - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <!-- Tambahkan CKEditor -->
    <script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
</head>
<body>
    <!-- Sidebar -->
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
                    <a class="nav-link " href="orders.php">
                        <i class="fas fa-shopping-cart"></i> Orders
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="pages.php">
                        <i class="fas fa-file-alt"></i> Pages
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
                    <i class="fas fa-file-alt text-primary"></i> Manage Pages
                </span>
                <div class="d-flex align-items-center">
                    <span class="navbar-text me-3">
                        Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                    </span>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <?php if (isset($_GET['edit'])): ?>
                <!-- EDIT PAGE -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-edit"></i> Edit Page: <?php echo htmlspecialchars($page['title']); ?></h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label>Title</label>
                                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($page['title']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Content</label>
                                <textarea name="content" id="content" rows="10" class="form-control" required><?php echo $page['content']; ?></textarea>
                                <script>
                                    CKEDITOR.replace('content');
                                </script>
                            </div>
                            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Changes</button>
                            <a href="pages.php" class="btn btn-secondary">Back</a>
                        </form>
                    </div>
                </div>

            <?php else: ?>
                <!-- LIST PAGES -->
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-list"></i> Website Pages</h5>
                        <a href="manage_faq.php" class="btn btn-light btn-sm">
                            <i class="fas fa-question-circle"></i> Manage FAQ
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_GET['success'])): ?>
                            <div class="alert alert-success">Page updated successfully!</div>
                        <?php endif; ?>
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Slug</th>
                                    <th>Last Updated</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pages as $page): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($page['title']); ?></td>
                                    <td><?php echo htmlspecialchars($page['slug']); ?></td>
                                    <td><?php echo htmlspecialchars($page['updated_at']); ?></td>
                                    <td>
                                        <?php if ($page['slug'] !== 'faq'): ?>
                                            <a href="pages.php?edit=<?php echo $page['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                        <?php else: ?>
                                            <a href="manage_faq.php" class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-eye"></i> Open FAQ Manager
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
