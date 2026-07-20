<?php
session_start();
include('config/dbcon.php');
include('includes/header.php'); 
require_once 'functions/userfunctions.php';
?>

<!-- CDN Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/alertify.min.css"/>
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/themes/bootstrap.min.css"/> 

<style>

.table thead {
  background-color: #f8f9fa;
}
</style>

<!-- Breadcrumb -->
<div class="bg-light border-bottom py-3 fade-in">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 align-items-center">
        <li class="breadcrumb-item">
          <a href="index.php" class="text-decoration-none text-primary-custom fw-semibold">
            <i class="bi bi-house-door-fill me-1"></i> Home
          </a>
        </li>
        <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">
          <i class="bi bi-bag-check-fill me-1 text-primary-custom"></i> My Orders
        </li>
      </ol>
    </nav>
  </div>
</div>

<!-- Orders Section -->
<div class="container py-3 fade-in">
  <div class="text-start mb-4">
    <h2 class="fw-bold text-primary-custom">My Orders</h2>
    <p class="text-muted">View all your recent orders and their details</p>
    <div class="" style="width:330px; height:3px; background:var(--primary-color); border-radius:4px;"></div>
  </div>

  <div class="card shadow-sm border-1">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
          <thead class="table-light">
            <tr>
              <th scope="col">#</th>
              <th scope="col">Tracking No</th>
              <th scope="col">Price</th>
              <th scope="col">Date</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php 
              $orders = getOrders();
              if(mysqli_num_rows($orders) > 0){
                $count = mysqli_num_rows($orders);
                foreach ($orders as $item){ ?>
                  <tr>
                    <td><?= $count--; ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($item['tracking_no']); ?></td>
                    <td class="text-success fw-bold"><?= htmlspecialchars($item['total_price']); ?>$</td>
                    <td><?= date('d M Y, H:i', strtotime($item['created_at'])); ?></td>
                    <td>
                      <a href="view-order.php?t=<?= urlencode($item['tracking_no']); ?>" 
                         class="btn btn-sm btn-primary-custom text-white">
                        <i class="bi bi-eye-fill me-1"></i> View
                      </a>
                    </td>
                  </tr>
                <?php }
              } else { ?>
                <tr>
                  <td colspan="5" class="text-muted py-4">You have no orders yet</td>
                </tr>
              <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>
