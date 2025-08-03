

<?php
include 'db.php';
include 'header.php';

// Fetch counts
$product_count = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM products");
if ($result) $product_count = mysqli_fetch_assoc($result)['count'];

$customer_count = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM customers");
if ($result) $customer_count = mysqli_fetch_assoc($result)['count'];

$ata_chaki_count = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM customer_products");
if ($result) $ata_chaki_count = mysqli_fetch_assoc($result)['count'];
?>

<style>
  .dashboard-card {
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    transition: transform 0.2s ease;
  }
  .dashboard-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
  }
  .dashboard-icon {
    font-size: 3rem;
    opacity: 0.7;
  }

  /* Responsive content wrapper margin */
  @media (min-width: 992px) {
    .content-wrapper {
      margin-left: 230px; /* sidebar width */
      padding: 30px 20px;
    }
  }
  @media (max-width: 991.98px) {
    .content-wrapper {
      margin-left: 0;
      padding: 15px 10px;
    }
  }
</style>

<div class="content-wrapper">
  <h2 class="mb-5 fw-bold text-secondary">Dashboard</h2>

  <div class="row g-4">
    <!-- Products -->
    <div class="col-12 col-md-6 col-lg-4">
      <div class="card dashboard-card bg-primary text-white h-100">
        <div class="card-body d-flex flex-column align-items-center justify-content-center">
          <div class="dashboard-icon mb-3"><i class="bi bi-box-seam"></i></div>
          <h5 class="card-title">Total Products</h5>
          <p class="display-4 fw-bold mb-0"><?php echo $product_count; ?></p>
        </div>
      </div>
    </div>

    <!-- Customers -->
    <div class="col-12 col-md-6 col-lg-4">
      <div class="card dashboard-card bg-success text-white h-100">
        <div class="card-body d-flex flex-column align-items-center justify-content-center">
          <div class="dashboard-icon mb-3"><i class="bi bi-people-fill"></i></div>
          <h5 class="card-title">Total Customers</h5>
          <p class="display-4 fw-bold mb-0"><?php echo $customer_count; ?></p>
        </div>
      </div>
    </div>

    <!-- Ata Chaki Records -->
    <div class="col-12 col-md-12 col-lg-4">
      <div class="card dashboard-card bg-info text-white h-100">
        <div class="card-body d-flex flex-column align-items-center justify-content-center">
          <div class="dashboard-icon mb-3"><i class="bi bi-card-list"></i></div>
          <h5 class="card-title">Ata Chaki Records</h5>
          <p class="display-4 fw-bold mb-0"><?php echo $ata_chaki_count; ?></p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
