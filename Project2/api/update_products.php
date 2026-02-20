<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo = getDBConnection();
        
        // Get form data
        $id = $_POST['id'];
        $name = $_POST['name'];
        $brand = $_POST['brand'];
        $price = $_POST['price'];
        $description = $_POST['description'];
        $category = $_POST['category'];
        
        // Check if product exists
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
            exit;
        }
        
        // Handle image upload if a new image is provided
        $imagePath = $product['image']; // Keep existing image by default
        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                // Delete old image if it's not the default
                if ($product['image'] !== 'uploads/default.jpg' && file_exists('../' . $product['image'])) {
                    unlink('../' . $product['image']);
                }
                $imagePath = 'uploads/' . $fileName;
            }
        }
        
        // Update product in database
        $stmt = $pdo->prepare("UPDATE products SET name = ?, brand = ?, price = ?, description = ?, category = ?, image = ? WHERE id = ?");
        $stmt->execute([$name, $brand, $price, $description, $category, $imagePath, $id]);
        
        echo json_encode(['success' => true, 'message' => 'Product updated successfully']);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Failed to update product: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>