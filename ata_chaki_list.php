

<?php
include 'db.php';
include 'header.php';

// --- Handle Actions ---
if (isset($_POST['update_product'])) {
  $id = intval($_POST['edit_id']);
  $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
  $weight_kg = floatval($_POST['weight_kg']);
  $price = floatval($_POST['price']);

  $update_sql = "UPDATE customer_products 
                 SET product_name = '$product_name', weight_kg = $weight_kg, price = $price 
                 WHERE id = $id LIMIT 1";
  mysqli_query($conn, $update_sql);
  echo "<script>window.location.href = '" . $_SERVER['PHP_SELF'] . "';</script>";
  exit;
}

if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  mysqli_query($conn, "DELETE FROM customer_products WHERE id = $id LIMIT 1");
  echo "<script>window.location.href = '" . $_SERVER['PHP_SELF'] . "';</script>";
  exit;
}

if (isset($_GET['handover']) && isset($_GET['auth'])) {
  $id = intval($_GET['handover']);
  $auth = $_GET['auth'];
  if ($auth === 'zahid955' || $auth === 'paid') {
    mysqli_query($conn, "UPDATE customer_products SET is_handed_over = 1 WHERE id = $id LIMIT 1");
  }
  echo "<script>window.location.href = '" . $_SERVER['PHP_SELF'] . "';</script>";
  exit;
}

if (isset($_GET['paid'])) {
  $id = intval($_GET['paid']);
  mysqli_query($conn, "UPDATE customer_products SET payment_status = 'paid' WHERE id = $id LIMIT 1");
  echo "<script>window.location.href = '" . $_SERVER['PHP_SELF'] . "';</script>";
  exit;
}
?>

<style>
  body { background-color: #f9f9f9; }
  .main-content { margin-left: 230px; padding: 20px; }
  @media (max-width: 768px) { .main-content { margin-left: 0; padding: 15px; } }
  .flash-border { border: 2px solid red; animation: flash 1s infinite; }
  @keyframes flash { 0% { background-color: #fff; } 50% { background-color: #ffe5e5; } 100% { background-color: #fff; } }
  
  /* Zebra striping on td cells based on row */
  table#recordTable tbody tr:nth-child(odd) td {
    background-color: #ffffff !important;
  }

  table#recordTable tbody tr:nth-child(even) td {
    background-color: #f2f2f2 !important;
  }
</style>

<div class="main-content">
  <h2 class="mb-4">Ata Chaki - Customer & Product List</h2>

  <div class="row mb-4">
    <div class="col-md-6 mb-2">
      <input type="text" id="searchName" class="form-control" placeholder="Search by customer name...">
    </div>
    <div class="col-md-6 mb-2">
      <input type="date" id="searchDate" class="form-control" placeholder="Filter by date...">
    </div>
  </div>

  <?php
  $sql = "SELECT c.id as cust_id, c.name, c.phone, 
                cp.id as prod_id, cp.product_name, cp.weight_kg, cp.price, 
                cp.payment_status, cp.is_handed_over, cp.created_at
          FROM customers c
          INNER JOIN customer_products cp ON c.id = cp.customer_id
          ORDER BY cp.created_at DESC";

  $result = mysqli_query($conn, $sql);
  $modals = '';
  ?>

  <div class="table-responsive">
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
      <table id="recordTable" class="table table-bordered text-center align-middle bg-white shadow-sm">
        <thead class="table-success text-uppercase">
          <tr>
            <th>Customer</th>
            <th>Phone</th>
            <th>Product</th>
            <th>Weight</th>
            <th>Price</th>
            <th>Date</th>
            <th>Payment</th>
            <th>Handover</th>
            <th>Remaining</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <?php
              $paid = ($row['payment_status'] === 'paid') ? '<span class="text-success fw-bold">Paid</span>' : '<span class="text-danger fw-bold">Unpaid</span>';
              $handover = ($row['is_handed_over']) ? '<span class="badge bg-success">Given</span>' : '<span class="badge bg-warning text-dark">Pending</span>';
              $total_kg = floatval($row['weight_kg']);
              $man = floor($total_kg / 40);
              $remaining_kg = $total_kg - ($man * 40);
              $kg = floor($remaining_kg);
              $gram = round(($remaining_kg - $kg) * 1000);
              $weight_display = "{$man} man {$kg} kg {$gram} g";
              $remaining_payment = ($row['payment_status'] === 'paid') ? 0 : $row['price'];
              $remaining_class = ($remaining_payment > 0) ? 'text-danger fw-bold flash-border' : 'text-success fw-bold';
              $date_formatted = date('d-M-Y', strtotime($row['created_at']));
            ?>
            <tr>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['phone']) ?></td>
              <td><?= htmlspecialchars($row['product_name']) ?></td>
              <td><?= $weight_display ?></td>
              <td>Rs. <?= number_format($row['price'], 2) ?></td>
              <td><?= $date_formatted ?></td>
              <td><?= $paid ?></td>
              <td><?= $handover ?></td>
              <td class="<?= $remaining_class ?>">Rs. <?= number_format($remaining_payment, 2) ?></td>
              <td>
                <a href="?paid=<?= $row['prod_id'] ?>" class="btn btn-sm btn-success mb-1" onclick="return confirm('Mark as paid?')">Paid</a>
                <button type="button" class="btn btn-sm btn-warning mb-1" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['prod_id'] ?>">Edit</button>
                <button type="button" class="btn btn-sm btn-primary mb-1" onclick="confirmHandover(<?= $row['prod_id'] ?>, this)">Handover</button>
                <a href="?delete=<?= $row['prod_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this record?')">Delete</a>
              </td>
            </tr>

            <?php
            ob_start();
            ?>
            <div class="modal fade" id="editModal<?= $row['prod_id'] ?>" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog">
                <form method="post">
                  <input type="hidden" name="edit_id" value="<?= $row['prod_id'] ?>">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Product</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <div class="mb-3">
                        <label>Product Name</label>
                        <input type="text" name="product_name" class="form-control" value="<?= htmlspecialchars($row['product_name']) ?>" required>
                      </div>
                      <div class="mb-3">
                        <label>Weight (kg)</label>
                        <input type="number" step="0.01" name="weight_kg" class="form-control" value="<?= $row['weight_kg'] ?>" required>
                      </div>
                      <div class="mb-3">
                        <label>Price (Rs.)</label>
                        <input type="number" name="price" class="form-control" value="<?= $row['price'] ?>" required>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="submit" name="update_product" class="btn btn-primary">Update</button>
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            <?php
            $modals .= ob_get_clean();
            ?>
          <?php endwhile; ?>
        </tbody>
      </table>

      <!-- Place all modals outside the table -->
      <?= $modals ?>

    <?php else: ?>
      <p class="text-muted">No records found.</p>
    <?php endif; ?>
  </div>
</div>

<script>
  function confirmHandover(id, btn) {
    const row = btn.closest("tr");
    const paymentStatus = row.querySelector("td:nth-child(7)").innerText.trim().toLowerCase();

    if (paymentStatus === "paid") {
      window.location.href = "?handover=" + id + "&auth=paid";
    } else {
      const password = prompt("The payment for this product is not received yet.\nTo handover without payment, enter password:");
      if (password === "zahid955") {
        window.location.href = "?handover=" + id + "&auth=" + password;
      } else if (password !== null) {
        alert("Incorrect password!");
      }
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    const nameInput = document.getElementById('searchName');
    const dateInput = document.getElementById('searchDate');
    const rows = document.querySelectorAll('#recordTable tbody tr');

    function formatDate(date) {
      const options = { day: '2-digit', month: 'short', year: 'numeric' };
      return new Date(date).toLocaleDateString('en-GB', options).replace(/ /g, '-');
    }

    function filterTable() {
      const nameFilter = nameInput.value.toLowerCase();
      const dateFilter = dateInput.value ? formatDate(dateInput.value).toLowerCase() : "";

      rows.forEach(row => {
        const name = row.cells[0].textContent.toLowerCase();
        const date = row.cells[5].textContent.toLowerCase();
        const matchName = name.includes(nameFilter);
        const matchDate = !dateFilter || date.includes(dateFilter);
        row.style.display = (matchName && matchDate) ? '' : 'none';
      });
    }

    nameInput.addEventListener('input', filterTable);
    dateInput.addEventListener('change', filterTable);
  });
</script>

<?php include 'footer.php'; ?>
