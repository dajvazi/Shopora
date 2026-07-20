<?php
session_start();
include('config/dbcon.php');
include('includes/header.php'); 
require_once 'functions/userfunctions.php';

if(isset($_GET['t'])) {
    $tracking_no = $_GET['t'];
    $orderData = checkTrackingNoValid($tracking_no);

    if(mysqli_num_rows($orderData) <= 0){
        echo '<div class="container py-5 text-center text-danger"><h4>Something went wrong!</h4></div>';
        include('includes/footer.php');
        die();
    }
} else {
    echo '<div class="container py-5 text-center text-danger"><h4>Something went wrong!</h4></div>';
    include('includes/footer.php');
    die();
}

$data = mysqli_fetch_array($orderData);
$grand_total = 0;
?>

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
        <li class="breadcrumb-item">
          <a href="cart.php" class="text-decoration-none text-primary-custom fw-semibold">
            <i class="bi bi-bag-check-fill me-1"></i> My Orders
          </a>
        </li>
        <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">
          <i class="bi bi-receipt-cutoff me-1 text-primary-custom"></i> Order Details
        </li>
      </ol>
    </nav>
  </div>
</div>

<!-- Order Details -->
<div class="container py-5 fade-in">
  <div class="card shadow-sm border-0">
    <div class="card-body">
      <div class="row">
        
        <!-- Delivery Details -->
        <div class="col-md-6">
          <h5 class="fw-bold text-primary-custom">Delivery Details</h5>
          <hr>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="fw-semibold">Name</label>
              <div class="border rounded p-2"><?= htmlspecialchars($data['name']); ?></div>
            </div>
            <div class="col-md-6">
              <label class="fw-semibold">Email</label>
              <div class="border rounded p-2"><?= htmlspecialchars($data['email']); ?></div>
            </div>
            <div class="col-md-6">
              <label class="fw-semibold">Phone</label>
              <div class="border rounded p-2"><?= htmlspecialchars($data['phone']); ?></div>
            </div>
            <div class="col-md-6">
              <label class="fw-semibold">Postal Code</label>
              <div class="border rounded p-2"><?= htmlspecialchars($data['postalcode']); ?></div>
            </div>
            <div class="col-md-12">
              <label class="fw-semibold">Address</label>
              <div class="border rounded p-2"><?= htmlspecialchars($data['address']); ?></div>
            </div>
          </div>
        </div>

        <!-- Order Details -->
        <div class="col-md-6">
          <h5 class="fw-bold text-primary-custom">Order Details</h5>
          <hr>
          <?php 
            $userId = $_SESSION['auth_user']['user_id'];
            $order_query = "SELECT o.id as oid, o.tracking_no, o.user_id, oi.*, p.* 
                            FROM orders o, order_items oi, products p 
                            WHERE o.user_id ='$userId' 
                            AND oi.order_id = o.id 
                            AND p.id = oi.prod_id 
                            AND o.tracking_no ='$tracking_no'";
            $order_query_run = mysqli_query($con,$order_query);

            if(mysqli_num_rows($order_query_run) > 0): ?>
              <div class="list-group">
                <?php foreach ($order_query_run as $item): 
                  $total = $item['selling_price'] * $item['qty'];
                  $grand_total += $total;
                ?>
                <div class="list-group-item border-0 border-bottom py-3">
                  <div class="d-flex align-items-center">
                    <img src="uploads/<?= htmlspecialchars($item['image']); ?>" 
                         alt="<?= htmlspecialchars($item['name']); ?>" 
                         width="60" height="60" 
                         class="rounded me-3 shadow-sm">
                    <div class="flex-grow-1">
                      <h6 class="mb-1 fw-semibold"><?= htmlspecialchars($item['name']); ?></h6>
                      <small class="text-muted">Price: <?= $item['selling_price']; ?>$</small>
                    </div>
                    <span class="badge shadow-sm text-primary-custom border border-primary-custom px-3 py-2">
                      <?= $item['qty']; ?>x
                    </span>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
          <?php else: ?>
              <p class="text-muted text-center my-4">No record found</p>
          <?php endif; ?>

          <?php if($grand_total > 0): ?>
            <div class="d-flex justify-content-between align-items-center mt-3 p-3 border-top">
              <h6 class="mb-0 fw-bold">Grand Total:</h6>
              <span class="fw-bold text-success fs-5"><?= $grand_total; ?>$</span>
            </div>
          <?php endif; ?>

          <div class="mt-3">
            <label class="fw-semibold">Payment</label>
            <div class="border rounded p-2 mb-2"><?= htmlspecialchars($data['payment_mode']); ?></div>

            <label class="fw-semibold">Status</label>
            <div class="border rounded p-2">
              <?php 
                if($data['status'] == 0){
                  echo "<span class='text-warning fw-semibold'>Under Process</span>";
                } elseif($data['status'] == 1){
                  echo "<span class='text-success fw-semibold'>Completed</span>";
                } elseif($data['status'] == 2){
                  echo "<span class='text-danger fw-semibold'>Cancelled</span>";
                }
              ?>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>
