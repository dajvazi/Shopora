<?php
    include('includes/header.php'); 
    include __DIR__ . '/../functions/myfunctions.php';

?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Add Products</h4>
                </div>
                <div class="card-body">
                    <form action="code.php" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-12">
                                <label class="mb-0">Select Category</label>
                                <select name="category_id" class="form-select">
                                    <option selected>Select Category</option>
                                    <?php
                                        $categories = getAll('categories');

                                        if(mysqli_num_rows($categories) > 0){
                                            foreach ($categories as $item) {
                                                ?>
                                                <option value="<?= $item['id']; ?>"><?= $item['name']; ?></option>
                                                <?php
                                            }
                                        }else{
                                            echo "No category available";
                                        }
                                        
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6 mt-2">
                                <label class="mb-0">Name</label>
                                <input type="text" name="name" placeholder="Enter product name" class="form-control">
                            </div>
                            <div class="col-md-6 mt-2">
                                <label class="mb-0">Slug</label>
                                <input type="text" name="slug" placeholder="Enter slug" class="form-control">
                            </div>
                            <div class="col-md-12 mt-2">
                                <label class="mb-0">Small Description</label>
                                <textarea rows="3" name="small_description" placeholder="Enter small descroption" class="form-control"></textarea>
                            </div>
                            <div class="col-md-12 mt-2">
                                <label class="mb-0">Description</label>
                                <textarea rows="3" name="description" placeholder="Enter descroption" class="form-control"></textarea>
                            </div>
                            <div class="col-md-6 mt-2">
                                <label class="mb-0">Original Price</label>
                                <input type="text" name="original_price" placeholder="Enter original price" class="form-control">
                            </div>
                            <div class="col-md-6 mt-2">
                                <label class="mb-0">Selling Price</label>
                                <input type="text" name="selling_price" placeholder="Enter selling price" class="form-control">
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-6 mt-3">
                                            <label class="mb-0">Upload Image</label>
                                            <input type="file" name="image" placeholder="Upload Image" class="form-control">
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <label class="mb-0">Quantity</label>
                                            <input type="number" name="qty" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-3 form-check mt-5">
                                            <input class="form-check-input" type="checkbox" name="status" id="status">
                                            <label class="form-check-label" for="status">Status</label>
                                        </div>
                                        <div class="col-md-3 form-check mt-5">
                                            <input class="form-check-input" type="checkbox" name="trending" id="trending">
                                            <label class="form-check-label" for="trending">Trending</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="position-relative d-flex mt-3">
                                <div class="me-auto">
                                    <a href="all-products.php" class="btn bg-gradient-primary">View all products</a>
                                </div>
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <input class="btn bg-gradient-secondary me-2" value="Cancel" type="button" name="cadd_products_btn">
                                    <input class="btn bg-gradient-primary" value="Save" type="submit" name="add_products_btn">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> 
</div> 
<?php include('includes/footer.php'); ?>