<?php
require_once '../includes/functions.php';
requireAdmin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo 'Invalid product ID';
    exit();
}

$product_id = (int)$_GET['id'];
$product = getProductById($product_id);

if (!$product) {
    echo 'Product not found';
    exit();
}

$categories = getCategories();
?>

<input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
<input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="edit_name" class="form-label">Product Name *</label>
        <input type="text" class="form-control" id="edit_name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
    </div>
    <div class="col-md-6 mb-3">
        <label for="edit_category_id" class="form-label">Category *</label>
        <select class="form-select" id="edit_category_id" name="category_id" required>
            <option value="">Select Category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category['id']; ?>" <?php echo $product['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<div class="mb-3">
    <label for="edit_description" class="form-label">Description</label>
    <textarea class="form-control" id="edit_description" name="description" rows="3"><?php echo htmlspecialchars($product['description']); ?></textarea>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="edit_price" class="form-label">Price *</label>
        <input type="number" class="form-control" id="edit_price" name="price" value="<?php echo $product['price']; ?>" step="0.01" min="0" required>
    </div>
    <div class="col-md-6 mb-3">
        <label for="edit_stock_quantity" class="form-label">Stock Quantity *</label>
        <input type="number" class="form-control" id="edit_stock_quantity" name="stock_quantity" value="<?php echo $product['stock_quantity']; ?>" min="0" required>
    </div>
</div>

<div class="mb-3">
    <label for="edit_image" class="form-label">Product Image (leave empty to keep current)</label>
    <input type="file" class="form-control" id="edit_image" name="image" accept="image/*">
    <?php if ($product['image']): ?>
        <div class="mt-2">
            <small class="text-muted">Current image:</small><br>
            <img src="../uploads/<?php echo $product['image']; ?>" alt="Current image" style="max-width: 100px; max-height: 100px; object-fit: cover;" class="border rounded">
        </div>
    <?php endif; ?>
</div>
