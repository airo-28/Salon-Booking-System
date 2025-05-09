<?php
session_start();
include '../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle inventory deletion
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    $_SESSION['message'] = "Product deleted successfully";
    header("Location: manage_inventory.php");
    exit();
}

// Fetch all inventory items
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY stock ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Inventory - Gwen's Salon</title>
    <?php include 'includes/header.php'; ?>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <h1>Manage Inventory</h1>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
        <?php endif; ?>
        
        <div class="d-flex justify-content-between mb-3">
            <a href="add_product.php" class="btn btn-primary">Add New Product</a>
        </div>
        
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Stock</th>
                                <th>Reorder Level</th>
                                <th>Unit</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($product = mysqli_fetch_assoc($products)): ?>
                            <tr class="<?= $product['stock'] <= $product['reorder_level'] ? 'table-warning' : ''; ?>">
                                <td><?= $product['id']; ?></td>
                                <td><?= htmlspecialchars($product['name']); ?></td>
                                <td><?= htmlspecialchars($product['category']); ?></td>
                                <td><?= $product['stock']; ?></td>
                                <td><?= $product['reorder_level']; ?></td>
                                <td><?= htmlspecialchars($product['unit']); ?></td>
                                <td>
                                    <a href="edit_product.php?id=<?= $product['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="manage_inventory.php?delete=<?= $product['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>