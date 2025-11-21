<?php
require_once '../includes/functions.php';

header('Content-Type: application/json');

$query = isset($_GET['q']) ? sanitize($_GET['q']) : '';

if (strlen($query) < 2) {
    echo json_encode(['html' => '']);
    exit();
}

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_active = 1 AND (p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?) LIMIT 10");
$search_param = "%$query%";
$stmt->execute([$search_param, $search_param, $search_param]);
$products = $stmt->fetchAll();

$html = '';
if (!empty($products)) {
    $html .= '<div class="row">';
    foreach ($products as $product) {
        $html .= '<div class="col-md-6 col-lg-4 mb-4">';
        $html .= '<div class="card h-100">';
        $html .= '<img src="' . ($product['image'] ? '../uploads/' . $product['image'] : 'https://via.placeholder.com/300x200?text=' . urlencode($product['name'])) . '" class="card-img-top product-image" alt="' . htmlspecialchars($product['name']) . '">';
        $html .= '<div class="card-body d-flex flex-column">';
        $html .= '<h5 class="card-title">' . htmlspecialchars($product['name']) . '</h5>';
        $html .= '<p class="card-text">' . htmlspecialchars(substr($product['description'], 0, 80)) . '...</p>';
        $html .= '<p class="card-text price">Rp ' . number_format($product['price'], 0, ',', '.') . '</p>';
        $html .= '<div class="mt-auto">';
        $html .= '<a href="product_detail.php?id=' . $product['id'] . '" class="btn btn-outline-primary me-2">View Details</a>';
        $html .= '<button class="btn btn-primary add-to-cart" data-product-id="' . $product['id'] . '">Add to Cart</button>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
    }
    $html .= '</div>';
} else {
    $html = '<div class="text-center py-5"><i class="fas fa-search fa-3x text-muted mb-3"></i><h3>No products found</h3><p class="text-muted">Try a different search term.</p></div>';
}

echo json_encode(['html' => $html]);
?>
