<?php
include('includes/header.php'); 
include __DIR__ . '/../functions/myfunctions.php';
?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/custom.js"></script>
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

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header py-4">
                    <h4>All Orders
                        <a href="order-history.php" class="btn btn-warning float-end">Orders History</a>
                    </h4>
                </div>
                <div class="card-body">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Tracking No</th>
                        <th>Price</th>
                        <th>Date</th>
                        <th>View</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $orders = getOrders();

                        if(mysqli_num_rows($orders) > 0){
                            foreach ($orders as $item) {
                            ?>
                                <tr>
                                    <td><?= $item['id']; ?></td>
                                    <td><?= $item['name']; ?></td>
                                    <td><?= $item['tracking_no']; ?></td>
                                    <td><?= $item['total_price']; ?></td>
                                    <td><?= $item['created_at']; ?></td>
                                    <td>
                                        <a href="view-order.php?t=<?= $item['tracking_no'] ;?>" class="btn btn-primary btn-md align-middle mt-3">View Details</a>
                                    </td>
                                 </tr>
                            <?php
                            }
                        }else{
                            ?>
                                <tr>
                                    <td colspan="6">No orders yet</td>
                                </tr>
                            <?php
                        }
                    ?>
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
