<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$result = $conn->query("SELECT * FROM services ORDER BY category, name ASC");
$services = [];
while ($service = $result->fetch_assoc()) {
    $services[$service['category']][] = $service;
}
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Service Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .category-heading {
            font-family: 'Playfair Display', serif;
            font-weight: 500;
            font-size: 1.4rem;
            border-left: 4px solid #d1bfa7;
            padding-left: 10px;
            color: #5a4e47;
            margin-top: 40px;
        }
        .card-img-top {
            height: 180px;
            object-fit: cover;
        }
        .employee-badge {
            background-color: #e3f2fd;
            color: #0d6efd;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-spa me-2"></i>Service Management</h1>
    </div>

    <div class="mb-4">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addServiceModal">
            <i class="fas fa-plus me-2"></i> Add New Service
        </button>
    </div>

    <?php foreach ($services as $category => $category_services): ?>
        <h4 class="category-heading"><?= htmlspecialchars($category) ?></h4>
        <div class="row">
            <?php foreach ($category_services as $service): ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <?php if ($service['image']): ?>
                            <img src="uploads/services/<?= htmlspecialchars($service['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($service['name']) ?>">
                        <?php else: ?>
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center">
                                <i class="fas fa-spa fa-4x text-muted"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($service['name']) ?></h5>
                            <p class="text-muted mb-2">₱<?= number_format($service['price'], 2) ?> - <?= htmlspecialchars($service['duration']) ?></p>
                            <?php if ($service['description']): ?>
                                <p class="card-text small text-muted"><?= nl2br(htmlspecialchars($service['description'])) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer bg-white">
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-sm btn-outline-primary edit-service" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editServiceModal"
                                        data-id="<?= $service['id'] ?>"
                                        data-name="<?= htmlspecialchars($service['name']) ?>"
                                        data-category="<?= htmlspecialchars($service['category']) ?>"
                                        data-price="<?= $service['price'] ?>"
                                        data-duration="<?= htmlspecialchars($service['duration']) ?>"
                                        data-description="<?= htmlspecialchars($service['description']) ?>"
                                        data-image="<?= htmlspecialchars($service['image']) ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-outline-danger delete-service"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteServiceModal"
                                        data-id="<?= $service['id'] ?>">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</div>

<div class="modal fade" id="addServiceModal" tabindex="-1" aria-labelledby="addServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addServiceModalLabel">Add New Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="actions/add_service.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="addServiceName" class="form-label">Service Name *</label>
                        <input type="text" class="form-control" id="addServiceName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="addServiceCategory" class="form-label">Category</label>
                        <input type="text" class="form-control" id="addServiceCategory" name="category">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="addServicePrice" class="form-label">Price *</label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" step="0.01" class="form-control" id="addServicePrice" name="price" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="addServiceDuration" class="form-label">Duration</label>
                            <input type="text" class="form-control" id="addServiceDuration" name="duration" placeholder="e.g., 60 mins">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="addServiceDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="addServiceDescription" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="addServiceImage" class="form-label">Service Image</label>
                        <input class="form-control" type="file" id="addServiceImage" name="image" accept="image/*">
                        <small class="text-muted">Recommended size: 600x400px (JPG/PNG)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Service</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editServiceModal" tabindex="-1" aria-labelledby="editServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editServiceModalLabel">Edit Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="actions/edit_service.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="service_id" id="editServiceId">
                    <div class="mb-3">
                        <label for="editServiceName" class="form-label">Service Name</label>
                        <input type="text" class="form-control" id="editServiceName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="editServiceCategory" class="form-label">Category</label>
                        <input type="text" class="form-control" id="editServiceCategory" name="category">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editServicePrice" class="form-label">Price</label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" step="0.01" class="form-control" id="editServicePrice" name="price" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editServiceDuration" class="form-label">Duration</label>
                            <input type="text" class="form-control" id="editServiceDuration" name="duration">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="editServiceDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="editServiceDescription" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="serviceImage" class="form-label">Service Image</label>
                        <input class="form-control" type="file" id="serviceImage" name="image">
                        <small class="text-muted">Leave blank to keep current image</small>
                        <div class="mt-2" id="currentImageContainer">
                            <img src="" id="currentImagePreview" style="max-height: 100px;" class="img-thumbnail d-none">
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

<div class="modal fade" id="deleteServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="actions/delete_service.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="service_id" id="deleteServiceId">
                    <p>Are you sure you want to delete this service?</p>
                    <p class="text-danger">This action cannot be undone!</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete Service</button>
                </div>
            </form>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('addServiceImage').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            let preview = document.getElementById('addServiceImagePreview');
            if (!preview) {
                preview = document.createElement('img');
                preview.id = 'addServiceImagePreview';
                preview.style.maxHeight = '150px';
                preview.className = 'img-thumbnail mt-2';
                document.getElementById('addServiceImage').parentNode.appendChild(preview);
            }
            preview.src = event.target.result;
        };
        reader.readAsDataURL(file);
    }
});

    document.getElementById('addServiceImage').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                let preview = document.getElementById('addServiceImagePreview');
                if (!preview) {
                    preview = document.createElement('img');
                    preview.id = 'addServiceImagePreview';
                    preview.style.maxHeight = '150px';
                    preview.classList.add('img-thumbnail', 'mt-2');
                    document.getElementById('addServiceImage').closest('.mb-3').appendChild(preview);
                }
                preview.src = event.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

   document.querySelectorAll('.edit-service').forEach(button => {
    button.addEventListener('click', function() {
        // Store all the data attributes
        const serviceData = {
            id: this.getAttribute('data-id'),
            name: this.getAttribute('data-name'),
            category: this.getAttribute('data-category'),
            price: this.getAttribute('data-price'),
            duration: this.getAttribute('data-duration'),
            description: this.getAttribute('data-description'),
            image: this.getAttribute('data-image')
        };

        // Get the modal instance
        const editModal = document.getElementById('editServiceModal');
        const modal = bootstrap.Modal.getInstance(editModal) || new bootstrap.Modal(editModal);

        // Set up a one-time listener for when the modal is shown
        editModal.addEventListener('shown.bs.modal', function modalShown() {
            // Populate all fields
            document.getElementById('editServiceId').value = serviceData.id;
            document.getElementById('editServiceName').value = serviceData.name;
            document.getElementById('editServiceCategory').value = serviceData.category;
            document.getElementById('editServicePrice').value = serviceData.price;
            document.getElementById('editServiceDuration').value = serviceData.duration;
            document.getElementById('editServiceDescription').value = serviceData.description;
            
            // Update the title
            document.getElementById('editingServiceName').textContent = serviceData.name;

            // Handle image preview
            const preview = document.getElementById('currentImagePreview');
            if (serviceData.image) {
                preview.src = '../uploads/services/' + serviceData.image;
                preview.classList.remove('d-none');
            } else {
                preview.classList.add('d-none');
            }
            
            // Remove this listener after it runs once
            editModal.removeEventListener('shown.bs.modal', modalShown);
        }, { once: true });

        // Show the modal
        modal.show();
    });
});

document.querySelectorAll('.delete-service').forEach(button => {
    button.addEventListener('click', () => {
        document.getElementById('deleteServiceId').value = button.getAttribute('data-id');
    });
});
</script>
</body>
</html>
