<?php
    include('includes/header.php'); 
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="row">
                <div class="col-12 mb-3">
                    <?php if(isset($_SESSION['message']))
                    {?>
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <strong>Hey! </strong><?= $_SESSION['message']; ?>.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php
                        unset($_SESSION['message']);
                    }
                    ?>
                    <h3 class="mb-0 h4 fw-bold">Dashboard</h3>
                    <p class="mb-4">
                        Check the sales, value and bounce rate by country.
                    </p>
                </div>

                <!-- Card 1 -->
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-2 ps-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-sm mb-0 text-capitalize">Today's Money</p>
                                    <h4 class="mb-0">$53k</h4>
                                </div>
                                <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
                                    <i class="bi bi-currency-dollar fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-2 ps-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-sm mb-0 text-capitalize">Total Users</p>
                                    <h4 class="mb-0">2300</h4>
                                </div>
                                <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
                                    <i class="bi bi-people fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-2 ps-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-sm mb-0 text-capitalize">Active Products</p>
                                    <h4 class="mb-0">3,462</h4>
                                </div>
                                <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
                                    <i class="bi bi-bar-chart-line fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-xl-3 col-sm-6">
                    <div class="card">
                        <div class="card-header p-2 ps-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-sm mb-0 text-capitalize">Sales</p>
                                    <h4 class="mb-0">$103,430</h4>
                                </div>
                                <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
                                    <i class="bi bi-cart-check fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div> 
        </div> 
    </div> 
</div> 

<?php include('includes/footer.php'); ?>