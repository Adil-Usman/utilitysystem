

  <?php
  include 'db.php';
  include 'header.php';

  // Initialize alert message and type
  $alert_message = '';
  $alert_type = '';

  if (isset($_POST['submit'])) {
      $cust_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
      $cust_phone = mysqli_real_escape_string($conn, $_POST['customer_phone']);
      $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
      $weight_kg = floatval($_POST['weight_kg']);
      $rate = floatval($_POST['rate']);
      $safai_rate = isset($_POST['enable_safai']) ? floatval($_POST['safai_rate']) : 0.00;
      $payment_status = $_POST['payment_status'];
      $record_date = $_POST['record_date'];

      $extra_charge = $safai_rate * $weight_kg;
      $price = ($rate * $weight_kg) + $extra_charge;

      $cust_sql = "INSERT INTO customers (name, phone) VALUES ('$cust_name', '$cust_phone')";
      if (mysqli_query($conn, $cust_sql)) {
          $customer_id = mysqli_insert_id($conn);

          $prod_sql = "INSERT INTO customer_products (customer_id, product_name, weight_kg, price, payment_status, created_at) 
                      VALUES ($customer_id, '$product_name', $weight_kg, $price, '$payment_status', '$record_date')";
          if (mysqli_query($conn, $prod_sql)) {
              $alert_message = "Record added successfully! Total price: Rs. " . number_format($price, 2);
              $alert_type = "success";
          } else {
              $alert_message = "Error adding product: " . mysqli_error($conn);
              $alert_type = "danger";
          }
      } else {
          $alert_message = "Error adding customer: " . mysqli_error($conn);
          $alert_type = "danger";
      }
  }
  ?>

  <!-- Background and Form Styling -->
  <style>
    body {
      background-color: #f8f9fa;
    }
    .form-container {
      background-color: rgba(255, 255, 255, 0.95);
      border-radius: 12px;
      padding: 30px;
      max-width: 650px;
      margin: 50px auto;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }
  </style>

  <div class="container">
    <?php if ($alert_message): ?>
      <div class="alert alert-<?= $alert_type ?> text-center fw-bold" role="alert">
        <?= htmlspecialchars($alert_message) ?>
      </div>
    <?php endif; ?>

    <div class="form-container">
      <h2 class="text-center mb-4">Add Ata Chaki Record</h2>

      <form method="post">
        <div class="mb-3">
          <label for="customer_name" class="form-label">Customer Name</label>
          <input type="text" class="form-control" id="customer_name" name="customer_name" required>
        </div>

        <div class="mb-3">
          <label for="customer_phone" class="form-label">Phone Number</label>
          <input type="text" class="form-control" id="customer_phone" name="customer_phone">
        </div>

        <div class="mb-3">
          <label for="product_name" class="form-label">Product Name</label>
          <input type="text" class="form-control" id="product_name" name="product_name" required>
        </div>

        <div class="mb-3">
          <label for="weight_kg" class="form-label">Weight (KG)</label>
          <input type="number" step="0.001" class="form-control" id="weight_kg" name="weight_kg" required>
        </div>

        <div class="mb-3">
          <label for="rate" class="form-label">Rate per KG (Rs.)</label>
          <input type="number" step="0.01" class="form-control" id="rate" name="rate" required>
        </div>

        <!-- Safai Checkbox -->
        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="enable_safai" name="enable_safai" checked>
          <label class="form-check-label" for="enable_safai">Apply Safai Charges</label>
        </div>

        <!-- Safai Rate Field -->
        <div class="mb-3" id="safai_rate_group">
          <label for="safai_rate" class="form-label">Safai Rate per KG (Rs.)</label>
          <input type="number" step="0.01" class="form-control" id="safai_rate" name="safai_rate" value="3.00">
        </div>

        <div class="mb-3">
          <label for="payment_status" class="form-label">Payment Status</label>
          <select class="form-select" id="payment_status" name="payment_status" required>
            <option value="unpaid">Unpaid</option>
            <option value="paid">Paid</option>
            <option value="advance">Advance Given</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="record_date" class="form-label">Date</label>
          <input type="date" class="form-control" id="record_date" name="record_date" value="<?= date('Y-m-d') ?>" required>
        </div>

        <button type="submit" name="submit" class="btn btn-success w-100">Add Record</button>
      </form>
    </div>
  </div>

  <!-- Safai Rate Toggle Script -->
  <script>
    const checkbox = document.getElementById('enable_safai');
    const safaiGroup = document.getElementById('safai_rate_group');

    function toggleSafaiInput() {
      safaiGroup.style.display = checkbox.checked ? 'block' : 'none';
    }

    checkbox.addEventListener('change', toggleSafaiInput);
    document.addEventListener('DOMContentLoaded', toggleSafaiInput);
  </script>

  <?php include 'footer.php'; ?>
