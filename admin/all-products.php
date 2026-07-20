<?php
include('includes/header.php'); 
require_once('../middleware/adminMiddleware.php');
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <?php if(isset($_SESSION['message'])): ?>
                <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
            <?php endif; ?>
            <div class="card">
                <div class="card-header">
                    <h4>All Products</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Image</th>
                                <th>Original Price</th>
                                <th>Selling Price</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $products = getAll("products");

                                if(mysqli_num_rows($products) > 0){
                                    foreach ($products as $item) {
                                        ?>
                                        <tr class="align-middle text-center">
                                            <td><?= $item['id']; ?></td>
                                            <td><?= $item['name']; ?></td>
                                            <td>
                                                <img src="../uploads/<?= $item['image']; ?>" width="60px" height="50px" alt="<?= $item['name']; ?>">    
                                            </td>
                                            <td>
                                                <?= $item['original_price']; ?>
                                            </td>
                                            <td>
                                                <?= $item['selling_price']; ?>
                                            </td>
                                            <td>
                                                <?= $item['qty']; ?>
                                            </td>
                                            <td>
                                                <?= $item['status'] == '0' ? "Visible" : "Hidden"; ?>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2 justify-content-center align-items-center">
                                                    <button type="button" class="btn btn-bg bg-gradient-secondary h-100"
                                                        data-id="<?= $item['id']; ?>" 
                                                        data-name="<?= $item['name']; ?>" 
                                                        data-slug="<?= $item['slug']; ?>"
                                                        data-small_description="<?= $item['small_description']; ?>"
                                                        data-description="<?= $item['description']; ?>"
                                                        data-original_price="<?= $item['original_price']; ?>"
                                                        data-selling_price="<?= $item['selling_price']; ?>"
                                                        data-qty="<?= $item['qty']; ?>"
                                                        data-status="<?= $item['status']; ?>"
                                                        data-trending="<?= $item['trending']; ?>"
                                                        data-image="<?= $item['image']; ?>"
                                                        data-category_id="<?= $item['category_id']; ?>"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editProductModal"
                                                    >
                                                        Edit
                                                    </button>
                                                    <form action="code.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                                        <input type="hidden" name="product_id" value="<?= $item['id']; ?>">
                                                        <button type="submit" name="delete_product_btn" class="btn btn-bg bg-gradient-primary w-100 h-100">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='8' class='text-center'>No record found</td></tr>";
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="code.php" method="POST" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body row">
          <input type="hidden" name="edit_product_id" id="edit_product_id">
          <input type="hidden" name="old_image" id="edit_old_image">

          <div class="col-md-6 mb-3">
            <label>Product Name</label>
            <input type="text" name="edit_name" id="edit_name" class="form-control" required>
          </div>

          <div class="col-md-6 mb-3">
            <label>Slug</label>
            <input type="text" name="edit_slug" id="edit_slug" class="form-control" required>
          </div>

          <div class="col-md-6 mb-3">
            <label>Category ID</label>
            <input type="number" name="edit_category_id" id="edit_category_id" class="form-control" required>
          </div>

          <div class="col-md-6 mb-3">
            <label>Small Description</label>
            <input type="text" name="edit_small_description" id="edit_small_description" class="form-control">
          </div>

          <div class="col-md-12 mb-3">
            <label>Description</label>
            <textarea name="edit_description" id="edit_description" rows="3" class="form-control"></textarea>
          </div>

          <div class="col-md-4 mb-3">
            <label>Original Price</label>
            <input type="number" step="0.01" name="edit_original_price" id="edit_original_price" class="form-control">
          </div>

          <div class="col-md-4 mb-3">
            <label>Selling Price</label>
            <input type="number" step="0.01" name="edit_selling_price" id="edit_selling_price" class="form-control">
          </div>

          <div class="col-md-4 mb-3">
            <label>Quantity</label>
            <input type="number" name="edit_qty" id="edit_qty" class="form-control">
          </div>

          <div class="col-md-6 mb-3">
            <label>Current Image</label><br>
            <img src="" id="edit_current_image" alt="Product Image" width="100" class="mb-2">
          </div>

          <div class="col-md-6 mb-3">
            <label>Upload New Image</label>
            <input type="file" name="image" class="form-control">
          </div>

          <div class="form-check col-md-3">
            <input type="checkbox" class="form-check-input" name="edit_status" id="edit_status">
            <label class="form-check-label" for="edit_status">Status (Hidden)</label>
          </div>

          <div class="form-check col-md-3">
            <input type="checkbox" class="form-check-input" name="edit_trending" id="edit_trending">
            <label class="form-check-label" for="edit_trending">Trending</label>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="update_product_btn" class="btn btn-primary">Save</button>
        </div>
      </div>
    </form>
  </div>
</div>


<script>
    document.getElementById('editProductModal').addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;

    document.getElementById('edit_product_id').value = button.getAttribute('data-id');
    document.getElementById('edit_name').value = button.getAttribute('data-name');
    document.getElementById('edit_slug').value = button.getAttribute('data-slug');
    document.getElementById('edit_small_description').value = button.getAttribute('data-small_description');
    document.getElementById('edit_description').value = button.getAttribute('data-description');
    document.getElementById('edit_original_price').value = button.getAttribute('data-original_price');
    document.getElementById('edit_selling_price').value = button.getAttribute('data-selling_price');
    document.getElementById('edit_qty').value = button.getAttribute('data-qty');
    document.getElementById('edit_status').checked = button.getAttribute('data-status') == '1';
    document.getElementById('edit_trending').checked = button.getAttribute('data-trending') == '1';
    document.getElementById('edit_current_image').src = '../uploads/' + button.getAttribute('data-image');
    document.getElementById('edit_old_image').value = button.getAttribute('data-image');
    document.getElementById('edit_category_id').value = button.getAttribute('data-category_id');
    });

</script>

<?php include('includes/footer.php'); ?>
