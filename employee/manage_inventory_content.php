<?php
include '../db_conn.php';

// Get filter parameters from request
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