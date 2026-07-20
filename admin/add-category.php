<?php
    include('includes/header.php'); 
    include __DIR__ . '/../functions/myfunctions.php';

?>

<div class="container">
    <div class="row">
        
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Add Category</h4>
                </div>
                <div class="card-body">
                    <form action="code.php" method="post" enctype="multipart/form-data">
                        <div class="row">
                        <div class="col-md-6">
                                <label for="">Name</label>
                                <input type="text" name="name" placeholder="Enter category name" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="">Slug</label>
                                <input type="text" name="slug" placeholder="Enter the slug" class="form-control">
                            </div>
                            <div class="col-md-12 mt-3">
                                <label for="">Description</label>
                                <textarea rows="3" name="description" placeholder="Enter descroption" class="form-control"></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mt-3">
                                    <label for="">Upload Image</label>
                                    <input type="file" name="image" placeholder="Upload Image" class="form-control">
                                </div>
                            <div class="d-block col-md-6 mt-4">
                                <div class="form-check ">
                                    <input class="form-check-input" type="checkbox" name="status" id="status">
                                    <label class="form-check-label" for="status">
                                        Status
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="popular" id="popular">
                                    <label class="form-check-label" for="popular">
                                        Popular
                                    </label>
                                </div>
                            </div>
                            <div class="position-relative d-flex mt-3">
                                <div class="me-auto">
                                    <a href="all-categories.php" class="btn bg-gradient-primary">View all categories</a>
                                </div>
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <input class="btn bg-gradient-secondary me-2" value="Cancel" type="button" name="cadd_category_btn">
                                    <input class="btn bg-gradient-primary" value="Save" type="submit" name="add_category_btn">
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