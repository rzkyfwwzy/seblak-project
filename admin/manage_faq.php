<?php
require_once '../includes/functions.php';
requireAdmin();
$conn = getDBConnection();

// --- Tambah FAQ ---
if (isset($_POST['add_faq'])) {
    $question = $_POST['question'];
    $answer = $_POST['answer'];
    $stmt = $conn->prepare("INSERT INTO faq_items (question, answer) VALUES (?, ?)");
    $stmt->execute([$question, $answer]);
    header("Location: manage_faq.php?success=added");
    exit;
}

// --- Edit FAQ ---
if (isset($_POST['update_faq'])) {
    $id = $_POST['id'];
    $question = $_POST['question'];
    $answer = $_POST['answer'];
    $stmt = $conn->prepare("UPDATE faq_items SET question=?, answer=? WHERE id=?");
    $stmt->execute([$question, $answer, $id]);
    header("Location: manage_faq.php?success=updated");
    exit;
}

// --- Hapus FAQ ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM faq_items WHERE id=?");
    $stmt->execute([$id]);
    header("Location: manage_faq.php?success=deleted");
    exit;
}

// --- Ambil data untuk diedit ---
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM faq_items WHERE id=?");
    $stmt->execute([$id]);
    $editData = $stmt->fetch();
}

// --- Ambil semua FAQ ---
$faqs = $conn->query("SELECT * FROM faq_items ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manage FAQ - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- Sidebar -->
<div class="admin-sidebar">
    <div class="p-3">
        <h5 class="text-white mb-4">
            <i class="fas fa-tachometer-alt"></i> Admin Panel
        </h5>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="products.php"><i class="fas fa-box"></i> Products</a></li>
            <li class="nav-item"><a class="nav-link" href="categories.php"><i class="fas fa-tags"></i> Categories</a></li>
            <li class="nav-item"><a class="nav-link" href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
            <li class="nav-item"><a class="nav-link" href="customers.php"><i class="fas fa-users"></i> Customers</a></li>
            <li class="nav-item"><a class="nav-link active" href="manage_faq.php"><i class="fas fa-question-circle"></i> FAQ</a></li>
            <li class="nav-item mt-3"><a class="nav-link text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
</div>

<div class="admin-content">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1"><i class="fas fa-question-circle text-primary"></i> Manage FAQ</span>
        </div>
    </nav>

    <div class="container-fluid">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php
                    if ($_GET['success'] === 'added') echo "FAQ berhasil ditambahkan!";
                    elseif ($_GET['success'] === 'updated') echo "FAQ berhasil diperbarui!";
                    elseif ($_GET['success'] === 'deleted') echo "FAQ berhasil dihapus!";
                ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas <?php echo $editData ? 'fa-edit' : 'fa-plus'; ?>"></i>
                            <?php echo $editData ? 'Edit FAQ' : 'Tambah FAQ'; ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <?php if ($editData): ?>
                                <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
                            <?php endif; ?>
                            <div class="mb-3">
                                <label>Pertanyaan</label>
                                <input type="text" name="question" class="form-control" required value="<?php echo htmlspecialchars($editData['question'] ?? ''); ?>">
                            </div>
                            <div class="mb-3">
                                <label>Jawaban</label>
                                <textarea name="answer" rows="4" class="form-control" required><?php echo htmlspecialchars($editData['answer'] ?? ''); ?></textarea>
                            </div>
                            <button type="submit" name="<?php echo $editData ? 'update_faq' : 'add_faq'; ?>" class="btn btn-success w-100">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <?php if ($editData): ?>
                                <a href="manage_faq.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between">
                        <h5 class="mb-0"><i class="fas fa-list"></i> Daftar FAQ</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($faqs)): ?>
                            <p class="text-muted">Belum ada FAQ yang ditambahkan.</p>
                        <?php else: ?>
                            <table class="table table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>Pertanyaan</th>
                                        <th>Jawaban</th>
                                        <th style="width: 150px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($faqs as $faq): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($faq['question']); ?></td>
                                            <td><?php echo htmlspecialchars(substr($faq['answer'], 0, 80)) . '...'; ?></td>
                                            <td>
                                                <a href="manage_faq.php?edit=<?php echo $faq['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="manage_faq.php?delete=<?php echo $faq['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin hapus FAQ ini?');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
