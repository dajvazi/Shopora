<?php 
    session_start();
    include('includes/header.php');
    require_once 'functions/userfunctions.php';

    if(isset($_GET['category'])){
        $category_slug = $_GET['category'];
        $category_data = getSlugActive("categories", $category_slug);
        $category = mysqli_fetch_array($category_data);
        $cid = $category['id'] ?? null;
    }
?>

<!-- Breadcrumb -->
<div class="breadcrumb-section py-4 bg-light border-bottom fade-in">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 align-items-center">
        <li class="breadcrumb-item">
          <a href="index.php" class="text-decoration-none d-flex align-items-center text-primary-custom">
            <i class="bi bi-house-door-fill me-1"></i> Home
          </a>
        </li>
        <li class="breadcrumb-item">
          <a href="categories.php" class="text-decoration-none d-flex align-items-center text-primary-custom">
            <i class="bi bi-grid-fill me-1"></i> Collections
          </a>
        </li>
        <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">
          <i class="bi bi-box-seam me-1 text-primary-custom"></i> <?= $category['name']; ?>
        </li>
      </ol>
    </nav>
  </div>
</div>

<div class="py-2 fade-in">
  <div class="container">
    <div class="text-start mb-5">
      <h1 class="fw-bold text-primary-custom"><?= $category['name']; ?></h1>
      <p class="text-muted">Browse all products available in this category</p>
      <div class="" style="width: 340px; height: 4px; background: var(--gradient-primary); border-radius: 10px;"></div>
    </div>

    <div class="row g-4">
      <?php 
        if(isset($cid)){
          $products = getProdByCategory($cid);

          if(mysqli_num_rows($products) > 0){
            foreach ($products as $item) { ?>
              <div class="col-sm-6 col-md-4 col-lg-3">
                <a class="text-decoration-none" href="product-view.php?product=<?= $item['slug'];?>">
                  <div class="card card-custom product-card h-100 shadow-sm border-0">
                    <div class="position-relative">
                      <?php if($item['trending']){ ?>
                        <span class="product-badge">🔥 Trending</span>
                      <?php } ?>
                      <img src="uploads/<?= $item['image']; ?>" 
                        alt="<?= $item['name']; ?>" 
                        class="card-img-top card-image rounded-top">
                    </div>
                    <div class="card-body text-center">
                      <h6 class="card-title fw-semibold mb-2 text-dark"><?= $item['name']; ?></h6>
                      <p class="text-muted small mb-0">View details</p>
                    </div>
                  </div>
                </a>
              </div>
          <?php }
          } else {
            echo '<div class="col-12 text-center text-muted">No products available in this category</div>';
          }
        } else {
          echo '<div class="col-12 text-center text-danger">Invalid category</div>';
        }
      ?>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>
