<?php
include 'db.php';
include 'header.php';

// Initialize alert message and type
$alert_message = '';
$alert_type = '';

// Handle delete request


// Handle update request (via POST)
if (isset($_POST['edit_product'])) {
    $edit_id = intval($_POST['edit_id']);
    $edit_name = mysqli_real_escape_string($conn, $_POST['edit_name']);
    $edit_rate = floatval($_POST['edit_rate']);
     
    $update_sql = "UPDATE products SET name = '$edit_name', rate = $edit_rate WHERE id = $edit_id";
    if (mysqli_query($conn, $update_sql)) {
        $alert_message = "Product updated successfully.";
        $alert_type = "success";
    } else {
        $alert_message = "Error updating product: " . mysqli_error($conn);
        $alert_type = "danger";
    }
}

// Fetch all products
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<head>
    <style>
        body {
            background: url('data:image/jpeg;base64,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') no-repeat center center fixed;
            background-size: cover;
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 100px; /* Increased margin to move table away from navbar */
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        .table-responsive {
            width: 80%; /* Adjust table width */
            margin: 0 auto; /* Center the table */
        }
        .table {
            background-color: #fff; /* White background for table readability */
        }
    </style>
</head>

<div class="container">
    <?php if ($alert_message): ?>
        <div class="alert alert-<?= $alert_type ?> text-center fw-bold" role="alert">
            <?= htmlspecialchars($alert_message) ?>
        </div>
    <?php endif; ?>

    <h2 class="text-center mb-4">Manage Products</h2>

    <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Rate (Rs.)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($product = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $product['id'] ?></td>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td><?= number_format($product['rate'], 2) ?></td>
                            <td>
                                <button class="btn btn-sm btn-info me-1" 
                                        onclick='openEditModal(<?= $product['id'] ?>, <?= json_encode($product['name']) ?>, <?= $product['rate'] ?>)'>
                                    Edit
                                </button>
                                <a href="?delete=<?= $product['id'] ?>" class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this product?');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="text-muted text-center">No products found.</p>
    <?php endif; ?>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" id="editProductForm" class="modal-content" action="">
            <div class="modal-header">
                <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="edit_id" id="edit_id">

                <div class="mb-3">
                    <label for="edit_name" class="form-label">Product Name</label>
                    <input type="text" class="form-control" id="edit_name" name="edit_name" required>
                </div>

                <div class="mb-3">
                    <label for="edit_rate" class="form-label">Rate (Rs.)</label>
                    <div class="input-group">
                        <button type="button" class="btn btn-outline-secondary" onclick="changeRate(-1)">-1</button>
                        <input type="number" step="0.01" class="form-control" id="edit_rate" name="edit_rate" required>
                        <button type="button" class="btn btn-outline-secondary" onclick="changeRate(1)">+1</button>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="edit_product" class="btn btn-primary">Save changes</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
// Bootstrap 5 modal instance
let editModal = new bootstrap.Modal(document.getElementById('editProductModal'));

// Open modal with product data
function openEditModal(id, name, rate) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_rate').value = rate.toFixed(2);
    editModal.show();
}

// Increment or decrement rate by 1
function changeRate(amount) {
    const rateInput = document.getElementById('edit_rate');
    let currentValue = parseFloat(rateInput.value) || 0;
    currentValue += amount;
    if (currentValue < 0) currentValue = 0;
    rateInput.value = currentValue.toFixed(2);
}
</script>

<?php include 'footer.php'; ?>