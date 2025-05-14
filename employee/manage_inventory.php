<?php
$pageTitle = "Manage Inventory";
include '../db_conn.php';

// Check if this is an AJAX request
$is_ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

// Get filter parameters
$category_filter = isset($_REQUEST['category']) ? $_REQUEST['category'] : 'all';
$search_query = isset($_REQUEST['search']) ? trim($_REQUEST['search']) : '';
$page = isset($_REQUEST['page']) ? max(1, intval($_REQUEST['page'])) : 1;
$per_page = 10;

// Base query
$query = "SELECT p.*, s.name as supplier_name 
          FROM products p
          LEFT JOIN suppliers s ON p.supplier_id = s.id";

$where = [];
$params = [];
$types = '';

// Apply category filter
if ($category_filter != 'all') {
    $where[] = "p.category = ?";
    $params[] = $category_filter;
    $types .= 's';
}

// Apply search filter
if (!empty($search_query)) {
    $where[] = "p.name LIKE ?";
    $params[] = "%$search_query%";
    $types .= 's';
}

// Add WHERE clause if needed
if (!empty($where)) {
    $query .= " WHERE " . implode(" AND ", $where);
}

// Get total count for pagination
$count_query = "SELECT COUNT(*) as total FROM products p" . (!empty($where) ? " WHERE " . implode(" AND ", $where) : "");
$count_stmt = $conn->prepare($count_query);
if (!empty($params)) {
    $count_stmt->bind_param($types, ...$params);
}
$count_stmt->execute();
$total_items = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_items / $per_page);

// Add sorting and pagination
$query .= " ORDER BY p.name ASC LIMIT ?, ?";
$offset = ($page - 1) * $per_page;
$params[] = $offset;
$params[] = $per_page;
$types .= 'ii';

// Execute main query
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Get all categories for filter dropdown
$categories = $conn->query("SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != '' ORDER BY category ASC")->fetch_all(MYSQLI_ASSOC);
$suppliers = $conn->query("SELECT id, name FROM suppliers ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);

// If this is an AJAX request, return only the content
if ($is_ajax) {
    ob_start();
    ?>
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
                <?php if ($result->num_rows > 0): ?>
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
                            <button class="btn btn-sm btn-outline-success edit-product-btn"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editProductModal"
                                    data-id="<?= $product['id'] ?>"
                                    data-name="<?= htmlspecialchars($product['name']) ?>"
                                    data-category="<?= htmlspecialchars($product['category']) ?>"
                                    data-stock="<?= $product['stock'] ?>"
                                    data-reorder="<?= $product['reorder_level'] ?>"
                                    data-unit="<?= htmlspecialchars($product['unit']) ?>"
                                    data-supplier="<?= $product['supplier_id'] ?>">
                                <i class="fas fa-edit"></i> Edit
                            </button>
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
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-box-open fa-2x text-muted mb-3"></i>
                            <h5>No products found</h5>
                            <p class="text-muted">Try adjusting your filters or search</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <nav aria-label="Inventory pagination" class="mt-4">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="#" data-page="<?= $page - 1 ?>">
                    <i class="fas fa-chevron-left"></i>
                </a>
            </li>
            
            <?php 
            // Show page numbers
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);
            
            if ($start_page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="#" data-page="1">1</a>
                </li>
                <?php if ($start_page > 2): ?>
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                <?php endif; ?>
            <?php endif; ?>
            
            <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link" href="#" data-page="<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            
            <?php if ($end_page < $total_pages): ?>
                <?php if ($end_page < $total_pages - 1): ?>
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                <?php endif; ?>
                <li class="page-item">
                    <a class="page-link" href="#" data-page="<?= $total_pages ?>"><?= $total_pages ?></a>
                </li>
            <?php endif; ?>
            
            <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                <a class="page-link" href="#" data-page="<?= $page + 1 ?>">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>
    <?php
    echo ob_get_clean();
    exit();
}
?>

<div class="main-wrapper">
    <div class="main-content p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-boxes me-2"></i>Inventory Management</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="fas fa-plus me-2"></i>Add Item
            </button>
        </div>

        <!-- Filter and Search Controls -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form id="inventory-filter-form" class="row g-3">
                    <div class="col-md-4">
                        <label for="category-filter" class="form-label">Category</label>
                        <select class="form-select" id="category-filter" name="category">
                            <option value="all" <?= $category_filter == 'all' ? 'selected' : '' ?>>All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat['category']) ?>" <?= $category_filter == $cat['category'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['category']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label for="search-input" class="form-label">Search Products</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="search-input" name="search" 
                                   placeholder="Search by product name..." value="<?= htmlspecialchars($search_query) ?>">
                            <button class="btn btn-outline-secondary" type="button" id="clear-search">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-filter me-1"></i> Apply
                        </button>
                        <button type="button" id="reset-filters" class="btn btn-outline-secondary">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div id="inventory-results">
                    <?php include 'manage_inventory_content.php'; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add this section right before the closing </div> of main-wrapper -->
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

<!-- Add Product Modal (existing) -->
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

<!-- Edit Product Modal (new) -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="actions/edit_product.php" method="POST">
                <input type="hidden" name="product_id" id="editProductId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editProductName" class="form-label">Product Name *</label>
                        <input type="text" class="form-control" id="editProductName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="editProductCategory" class="form-label">Category</label>
                        <input type="text" class="form-control" id="editProductCategory" name="category">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editProductStock" class="form-label">Current Stock *</label>
                            <input type="number" class="form-control" id="editProductStock" name="stock" required min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editProductReorder" class="form-label">Reorder Level</label>
                            <input type="number" class="form-control" id="editProductReorder" name="reorder_level" min="0">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editProductUnit" class="form-label">Unit</label>
                            <select class="form-select" id="editProductUnit" name="unit">
                                <option value="bottles">Bottles</option>
                                <option value="tubes">Tubes</option>
                                <option value="packs">Packs</option>
                                <option value="units">Units</option>
                                <option value="kits">Kits</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editProductSupplier" class="form-label">Supplier</label>
                            <select class="form-select" id="editProductSupplier" name="supplier_id">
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
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('inventory-filter-form');
    const searchInput = document.getElementById('search-input');
    const clearSearchBtn = document.getElementById('clear-search');
    const resetFiltersBtn = document.getElementById('reset-filters');
    const inventoryResults = document.getElementById('inventory-results');

    // Clear search input
    clearSearchBtn.addEventListener('click', function() {
        searchInput.value = '';
        filterForm.dispatchEvent(new Event('submit'));
    });

    // Reset all filters
    resetFiltersBtn.addEventListener('click', function() {
        document.getElementById('category-filter').value = 'all';
        searchInput.value = '';
        filterForm.dispatchEvent(new Event('submit'));
    });

    // Handle form submission with AJAX
    filterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const params = new URLSearchParams(formData);
        params.set('page', 1); // Reset to first page when filters change
        
        // Show loading state
        inventoryResults.innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading inventory...</p></div>';
        
        // Make AJAX request
        fetchInventory(params.toString());
    });

    // Handle pagination clicks
    document.addEventListener('click', function(e) {
        if (e.target.closest('.page-link[data-page]')) {
            e.preventDefault();
            const page = e.target.closest('.page-link[data-page]').getAttribute('data-page');
            const currentParams = new URLSearchParams(window.location.search);
            currentParams.set('page', page);
            
            // Show loading state
            inventoryResults.innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading inventory...</p></div>';
            
            fetchInventory(currentParams.toString());
        }
    });

    // Function to fetch inventory via AJAX
    function fetchInventory(queryString) {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', `manage_inventory.php?${queryString}`, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        
        xhr.onload = function() {
            if (this.status === 200) {
                inventoryResults.innerHTML = this.responseText;
                
                // Update URL without reloading
                history.pushState(null, '', `index.php?page=manage-inventory&${queryString}`);
                
                // Reinitialize modal event listeners
                initModals();
            } else {
                inventoryResults.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Error loading inventory. Please try again.
                    </div>
                `;
            }
        };
        
        xhr.onerror = function() {
            inventoryResults.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Network error. Please check your connection.
                </div>
            `;
        };
        
        xhr.send();
    }

    // Initialize modals
    function initModals() {
        // Restock modal
        const restockBtns = document.querySelectorAll('.restock-btn');
        restockBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const productId = this.getAttribute('data-id');
                const productName = this.getAttribute('data-name');
                const currentStock = this.getAttribute('data-current');
                
                document.getElementById('restockProductId').value = productId;
                document.getElementById('restockProductName').textContent = productName;
                document.getElementById('restockCurrentStock').textContent = currentStock;
            });
        });

        // Delete modal
        const deleteBtns = document.querySelectorAll('.delete-product-btn');
        deleteBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const productId = this.getAttribute('data-id');
                const productName = this.getAttribute('data-name');
                
                document.getElementById('deleteProductId').value = productId;
                document.getElementById('deleteProductName').textContent = productName;
            });
        });
    }// Initialize modals
function initModals() {
    // Edit modal
    const editBtns = document.querySelectorAll('.edit-product-btn');
    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('editProductId').value = this.getAttribute('data-id');
            document.getElementById('editProductName').value = this.getAttribute('data-name');
            document.getElementById('editProductCategory').value = this.getAttribute('data-category');
            document.getElementById('editProductStock').value = this.getAttribute('data-stock');
            document.getElementById('editProductReorder').value = this.getAttribute('data-reorder');
            document.getElementById('editProductUnit').value = this.getAttribute('data-unit');
            document.getElementById('editProductSupplier').value = this.getAttribute('data-supplier');
        });
    });

    // Restock modal
    const restockBtns = document.querySelectorAll('.restock-btn');
    restockBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('restockProductId').value = this.getAttribute('data-id');
            document.getElementById('restockProductName').textContent = this.getAttribute('data-name');
            document.getElementById('restockCurrentStock').textContent = this.getAttribute('data-current');
        });
    });

    // Delete modal
    const deleteBtns = document.querySelectorAll('.delete-product-btn');
    deleteBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('deleteProductId').value = this.getAttribute('data-id');
            document.getElementById('deleteProductName').textContent = this.getAttribute('data-name');
        });
    });
}

    // Initial modal setup
    initModals();
});
</script>

<!-- Include your existing modals and footer -->
<?php include 'includes/footer.php'; ?>