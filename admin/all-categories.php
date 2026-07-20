<?php
  include('includes/header.php'); 
  include __DIR__ . '/../functions/myfunctions.php';

?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <?php if(isset($_SESSION['message'])): ?>
                <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
            <?php endif; ?>
            <div class="card">
                <div class="card-header">
                    <h4>All Categories</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $category = getAll("categories");

                                if(mysqli_num_rows($category) > 0){
                                    foreach ($category as $item) {
                                        ?>
                                        <tr class="align-middle text-center">
                                            <td><?= $item['id']; ?></td>
                                            <td><?= $item['name']; ?></td>
                                            <td>
                                                <img src="../uploads/<?= $item['image']; ?>" width="60px" height="50px" alt="<?= $item['name']; ?>">    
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
                                                        data-description="<?= $item['description']; ?>"
                                                        data-status="<?= $item['status']; ?>"
                                                        data-popular="<?= $item['popular']; ?>"
                                                        data-image="<?= $item['image']; ?>"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editCategoryModal"
                                                    >
                                                        Edit
                                                    </button>
                                                    <form action="code.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                                        <input type="hidden" name="category_id" value="<?= $item['id']; ?>">
                                                        <button type="submit" name="delete_category_btn" class="btn btn-bg bg-gradient-primary w-100 h-100">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center'>No record found</td></tr>";
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="code.php" method="POST" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="edit_category_id" id="edit_category_id">
          <input type="hidden" name="old_image" id="edit_old_image">

          <div class="mb-3">
            <label>Name</label>
            <input type="text" name="edit_name" id="edit_name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Slug</label>
            <input type="text" name="edit_slug" id="edit_slug" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Description</label>
            <textarea name="edit_description" id="edit_description" rows="3" class="form-control"></textarea>
          </div>

          <div class="mb-3">
            <label>Current Image</label><br>
            <img src="" id="edit_current_image" alt="Category Image" width="100" class="mb-2">
          </div>

          <div class="mb-3">
            <label>Upload New Image</label>
            <input type="file" name="image" class="form-control">
          </div>

          <div class="form-check mb-2">
            <input type="checkbox" class="form-check-input" name="edit_status" id="edit_status">
            <label class="form-check-label" for="edit_status">Status (Hidden)</label>
          </div>

          <div class="form-check">
            <input type="checkbox" class="form-check-input" name="edit_popular" id="edit_popular">
            <label class="form-check-label" for="edit_popular">Popular</label>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="update_category_btn" class="btn btn-primary">Save</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
    // Modal population
    var editCategoryModal = document.getElementById('editCategoryModal');
    editCategoryModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;

        var id = button.getAttribute('data-id');
        var name = button.getAttribute('data-name');
        var slug = button.getAttribute('data-slug');
        var description = button.getAttribute('data-description');
        var status = button.getAttribute('data-status');
        var popular = button.getAttribute('data-popular');
        var image = button.getAttribute('data-image');

        // Fill the modal inputs
        document.getElementById('edit_category_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_slug').value = slug;
        document.getElementById('edit_description').value = description;
        document.getElementById('edit_status').checked = status == '1';
        document.getElementById('edit_popular').checked = popular == '1';
        document.getElementById('edit_current_image').src = '../uploads/' + image;
        document.getElementById('edit_old_image').value = image;
    });
</script>

<?php include('includes/footer.php'); ?>
