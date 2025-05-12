<?php
$pageTitle = "Manage Inventory";
include '../db_conn.php';

// Fetch all products with supplier information
$query = "SELECT p.*, s.name as supplier_name 
          FROM products p
          LEFT JOIN suppliers s ON p.supplier_id = s.id
          ORDER BY p.name ASC";
$result = $conn->query($query);

// Fetch suppliers for dropdown
$suppliers = $conn->query("SELECT id, name FROM suppliers ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);
?>

<div class="main-wrapper">
    <div class="main-content p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-boxes me-2"></i>Inventory Management</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="fas fa-plus me-2"></i>Add Item
            </button>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Current Stocks</th>
                                <th>Category</th>
                                <th>Stock Level</th>
                                <th>Supplier</th>
                                <th>Last Restock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($product = $result->fetch_assoc()): ?>
                            <tr class="<?= $product['stock'] <= $product['reorder_level'] ? 'table-warning' : '' ?>">
                                <td><?= htmlspecialchars($product['name']) ?></td>
                                <td><?= htmlspecialchars($product['stock']) ?></td>
                                <td><?= htmlspecialchars($product['category']) ?></td>
                                <td>
                                    <?= htmlspecialchars($product['stock']) ?> <?= htmlspecialchars($product['unit']) ?>
                                    <?php if ($product['stock'] <= $product['reorder_level']): ?>
                                        <span class="badge bg-danger ms-2">Low Stock</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($product['supplier_name'] ?? 'No supplier') ?></td>
                                <td>
                                    <?= $product['last_restocked_at'] ? date('M j, Y', strtotime($product['last_restocked_at'])) : 'Never' ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary restock-btn"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#restockModal"
                                            data-id="<?= $product['id'] ?>"
                                            data-name="<?= htmlspecialchars($product['name']) ?>"
                                            data-current="<?= $product['stock'] ?>">
                                        <i class="fas fa-truck"></i> Restock
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger delete-product-btn"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteProductModal"
                                            data-id="<?= $product['id'] ?>"
                                            data-name="<?= htmlspecialchars($product['name']) ?>">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (isset($_SESSION['alert_message'])): ?>
    <script>
    alert("<?= $_SESSION['alert_message'] ?>");
    </script>
    <?php 
    unset($_SESSION['alert_message']); 
    endif; 
?>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="actions/add_product.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="productName" class="form-label">Product Name *</label>
                        <input type="text" class="form-control" id="productName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="productCategory" class="form-label">Category</label>
                        <input type="text" class="form-control" id="productCategory" name="category">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="productStock" class="form-label">Initial Stock *</label>
                            <input type="number" class="form-control" id="productStock" name="stock" required min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="productReorder" class="form-label">Reorder Level</label>
                            <input type="number" class="form-control" id="productReorder" name="reorder_level" value="5" min="0">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="productUnit" class="form-label">Unit</label>
                            <select class="form-select" id="productUnit" name="unit">
                                <option value="bottles">Bottles</option>
                                <option value="tubes">Tubes</option>
                                <option value="packs">Packs</option>
                                <option value="units">Units</option>
                                <option value="kits">Kits</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="productSupplier" class="form-label">Supplier</label>
                            <select class="form-select" id="productSupplier" name="supplier_id">
                                <option value="">Select Supplier</option>
                                <?php foreach ($suppliers as $supplier): ?>
                                    <option value="<?= $supplier['id'] ?>"><?= htmlspecialchars($supplier['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Restock Modal -->
<div class="modal fade" id="restockModal" tabindex="-1" aria-labelledby="restockModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="restockModalLabel">Restock Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="actions/restock_product.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="product_id" id="restockProductId">
                    <div class="mb-3">
                        <label class="form-label">Product:</label>
                        <p class="fw-bold" id="restockProductName"></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Current Stock:</label>
                        <p id="restockCurrentStock"></p>
                    </div>
                    <div class="mb-3">
                        <label for="restockQuantity" class="form-label">Quantity to Add *</label>
                        <input type="number" class="form-control" id="restockQuantity" name="quantity" required min="1">
                    </div>
                    <div class="mb-3">
                        <label for="restockSupplier" class="form-label">Supplier</label>
                        <select class="form-select" id="restockSupplier" name="supplier_id">
                            <option value="">Select Supplier</option>
                            <?php foreach ($suppliers as $supplier): ?>
                                <option value="<?= $supplier['id'] ?>"><?= htmlspecialchars($supplier['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Confirm Restock</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Product Modal -->
<div class="modal fade" id="deleteProductModal" tabindex="-1" aria-labelledby="deleteProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteProductModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="actions/delete_product.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="product_id" id="deleteProductId">
                    <p>Are you sure you want to delete the product: <strong id="deleteProductName"></strong>?</p>
                    <p class="text-danger">This will permanently remove the product and its restock history!</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Restock Modal Handler
    const restockModal = document.getElementById('restockModal');
    if (restockModal) {
        restockModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            document.getElementById('restockProductId').value = button.getAttribute('data-id');
            document.getElementById('restockProductName').textContent = button.getAttribute('data-name');
            document.getElementById('restockCurrentStock').textContent = button.getAttribute('data-current');
        });
    }
    
    // Delete Product Modal Handler
    const deleteProductModal = document.getElementById('deleteProductModal');
    if (deleteProductModal) {
        deleteProductModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            document.getElementById('deleteProductId').value = button.getAttribute('data-id');
            document.getElementById('deleteProductName').textContent = button.getAttribute('data-name');
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>