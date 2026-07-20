<?php
include('includes/header.php'); 
include __DIR__ . '/../functions/myfunctions.php';

if(isset($_GET['t'])){
    $tracking_no = $_GET['t'];

    $orderData = checkTrackingNoValid($tracking_no);
    if(mysqli_num_rows($orderData) <= 0){
        echo '<h4>Something went wrong!</h4>';
        die();
    }

} else {
    echo '<h4>Something went wrong!</h4>';
    die();
}

$data = mysqli_fetch_array($orderData);
$grand_total = 0;

// Fetch order items
$order_query = "SELECT o.id as oid, o.tracking_no, o.user_id, oi.*, p.* 
                FROM orders o
                JOIN order_items oi ON oi.order_id = o.id
                JOIN products p ON p.id = oi.prod_id
                WHERE o.tracking_no = '$tracking_no'";
$order_query_run = mysqli_query($con, $order_query);

?>

<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/alertify.min.css"/>
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/themes/bootstrap.min.css"/> 

<style>
.qty {
  pointer-events: auto;  
  cursor: pointer;
  caret-color: transparent;
  user-select: none;    
}
.qty:focus {
  outline: none;
  box-shadow: none;
}
</style>

<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-body">

        <?php if(isset($_SESSION['message'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['message']; unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>

        <div class="row">

            <!-- Delivery Details -->
            <div class="col-md-6">
                <h5>Delivery Details</h5>
                <hr>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Name</label>
                        <div class="border p-1"><?= htmlspecialchars($data['name']); ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Email</label>
                        <div class="border p-1"><?= htmlspecialchars($data['email']); ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Phone</label>
                        <div class="border p-1"><?= htmlspecialchars($data['phone']); ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Postal Code</label>
                        <div class="border p-1"><?= htmlspecialchars($data['postalcode']); ?></div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="fw-bold">Address</label>
                        <div class="border p-1"><?= htmlspecialchars($data['address']); ?></div>
                    </div>
                </div>
            </div>

            <!-- Order Details -->
            <div class="col-md-6">
                <h5>Order Details</h5>
                <hr>

                <?php if(mysqli_num_rows($order_query_run) > 0): ?>
                    <div class="list-group">
                        <?php foreach ($order_query_run as $item): 
                            $total = $item['selling_price'] * $item['qty'];
                            $grand_total += $total;
                        ?>
                            <div class="list-group-item border rounded-3 mb-2 shadow-sm">
                                <div class="d-flex align-items-center">
                                    <img src="../uploads/<?= htmlspecialchars($item['image']); ?>" 
                                         alt="<?= htmlspecialchars($item['name']); ?>" 
                                         width="60" height="60" class="rounded me-3">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1"><?= htmlspecialchars($item['name']); ?></h6>
                                        <small class="text-muted">Price: <?= $item['selling_price']; ?>$</small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-outline-primary text-primary px-3 py-2"><?= $item['qty']; ?>x</span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No record found</p>
                <?php endif; ?>

                <?php if($grand_total > 0): ?>
                    <div class="d-flex justify-content-between align-items-center mt-3 p-3 border-top">
                        <h6 class="mb-0 fw-bold">Grand Total:</h6>
                        <span class="fw-bold text-success fs-5"><?= $grand_total; ?>$</span>
                    </div>
                <?php endif; ?>

                <label class="fw-bold mt-3">Payment</label>
                <div class="border p-1"><?= htmlspecialchars($data['payment_mode']); ?></div>

                <label class="fw-bold mt-3">Status</label>
                <div class="p-1">
                    <form action="code.php" method="POST">
                        <input type="hidden" name="tracking_no" value="<?= $data['tracking_no']; ?>">
                        <select name="order_status" class="form-select mb-2">
                            <option value="0" <?= $data['status'] == 0 ? "selected" : "" ?>>Under Process</option>
                            <option value="1" <?= $data['status'] == 1 ? "selected" : "" ?>>Completed</option>
                            <option value="2" <?= $data['status'] == 2 ? "selected" : "" ?>>Cancelled</option>
                        </select>
                        <button type="submit" class="btn btn-primary" name="update_order_btn">Update Status</button>
                    </form>
                </div>

            </div>

        </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/custom.js"></script>

<?php include('includes/footer.php'); ?>
