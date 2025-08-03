<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>AL Madina ATA Chaki</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS Bundle (includes Popper) at the end of body or in header -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Fixed header at top */
    .header-bar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 60px;
      background-color: #2e7d32;
      color: white;
      display: flex;
      align-items: center;
      padding: 0 20px;
      font-weight: 700;
      font-size: 1.5rem;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      z-index: 1030;
    }

    /* Fixed left sidebar */
    .sidebar {
      position: fixed;
      top: 60px; /* below header */
      left: 0;
      height: calc(100vh - 60px);
      width: 220px;
      background-color: #388e3c;
      padding-top: 20px;
      box-shadow: 2px 0 6px rgba(0,0,0,0.1);
      z-index: 1020;
    }

    .sidebar a {
      display: block;
      color: white;
      padding: 15px 20px;
      text-decoration: none;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }

    .sidebar a:hover, .sidebar a.active {
      background-color: #2e7d32;
      color: #a5d6a7;
      text-decoration: none;
    }

    /* Content area */
    .content-wrapper {
      margin-top: 60px; /* height of header */
      margin-left: 220px; /* width of sidebar */
      padding: 20px;
      min-height: calc(100vh - 60px);
      background: #f5f5f5;
    }
     .font{
          font-family: roboto;
     }
    /* Responsive for smaller screens */
    @media (max-width: 768px) {
      .sidebar {
        position: relative;
        height: auto;
        width: 100%;
        top: 0;
        box-shadow: none;
      }
      .content-wrapper {
        margin-left: 0;
        margin-top: 10px;
        padding: 10px;
      }
    }
  </style>
</head>
<body>

  <div class="header-bar text-center d-flex justify-content-center">
   <div class="text-center font fs-1">AL MADINA ATA CHAKI</div> 
  </div>

  <nav class="sidebar">
    <a href="dashboard.php" class="active">🗃Dashboard</a>
    <a href="add_product.php">🛒Add Product</a>
    <a href="add_ata_chaki.php">➕Add Ata Chaki Record</a>
    <a href="ata_chaki_list.php">📃Ata Chaki List</a>
    <a href="Weight_calc.php">💰Products Price</a>
    <a href="manage_products.php">👨‍💼Manage Products</a>
    <a href="index.php">📤Logout</a>
  </nav>

 

</body>
</html>
