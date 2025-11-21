<?php
require_once '../includes/functions.php';
requireAdmin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo 'Invalid category ID';
    exit();
}

$category_id = (int)$_GET['id'];
$category = getCategoryById($category_id);

if (!$category) {
    echo 'Category not found';
    exit();
}
?>

<input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
<input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

<div class="mb-3">
    <label for="edit_name" class="form-label">Category Name *</label>
    <input type="text" class="form-control" id="edit_name" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
</div>

<div class="mb-3">
    <label for="edit_description" class="form-label">Description</label>
    <textarea class="form-control" id="edit_description" name="description" rows="3"><?php echo htmlspecialchars($category['description']); ?></textarea>
</div>

<div class="mb-3">
    <label for="edit_image" class="form-label">Category Image (leave empty to keep current)</label>
    <input type="file" class="form-control" id="edit_image" name="image" accept="image/*">
    <?php if ($category['image']): ?>
        <div class="mt-2">
            <small class="text-muted">Current image:</small><br>
            <img src="../uploads/<?php echo $category['image']; ?>" alt="Current image" style="max-width: 100px; max-height: 100px; object-fit: cover;" class="border rounded">
        </div>
    <?php endif; ?>
</div>
