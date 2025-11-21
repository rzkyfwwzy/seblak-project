<?php
require_once 'includes/config.php';

try {
    $conn = getDBConnection();

    // Update products with image filenames
    $updates = [
        1 => 'product1.jpg',  // Seblak Original
        2 => 'product2.jpeg', // Seblak Seafood
        3 => 'product3.jpeg', // Extra Kerupuk
        4 => 'product4.jpg'   // Teh Manis
    ];

    foreach ($updates as $id => $image) {
        $stmt = $conn->prepare("UPDATE products SET image = ? WHERE id = ?");
        $stmt->execute([$image, $id]);
    }

    echo "Products updated with images successfully!";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
