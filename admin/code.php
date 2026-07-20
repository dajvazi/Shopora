<?php 
session_start();
include('../config/dbcon.php');
require_once __DIR__ .'/../functions/myfunctions.php';

if (isset($_POST['add_category_btn'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $slug = mysqli_real_escape_string($con, $_POST['slug']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $status = isset($_POST['status']) ? "1" : "0";
    $popular = isset($_POST['popular']) ? "1" : "0";

    $check_query = "SELECT * FROM categories WHERE name = ? OR slug = ?";
    $check_stmt = mysqli_prepare($con, $check_query);
    mysqli_stmt_bind_param($check_stmt, "ss", $name, $slug);
    mysqli_stmt_execute($check_stmt);
    $result = mysqli_stmt_get_result($check_stmt);

    if (mysqli_num_rows($result) > 0) {
        redirect('add-category.php', "Category with the same name or slug already exists!");
        exit();
    }
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = $_FILES['image']['name'];
        $image_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));

        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($image_ext, $allowed_ext)) {
            $filename = time() . '.' . $image_ext;
            $path = "../uploads/" . $filename;

            $query = "INSERT INTO categories (name, slug, description, status, popular, image)
                      VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($con, $query);
            mysqli_stmt_bind_param($stmt, "ssssss", $name, $slug, $description, $status, $popular, $filename);

            if (mysqli_stmt_execute($stmt)) {
                move_uploaded_file($_FILES['image']['tmp_name'], $path);
                redirect('add-category.php', "Category added successfully!");
            } else {
                redirect('add-category.php', "Database error: Failed to insert category.");
            }

        } else {
            redirect('add-category.php', "Invalid image format. Allowed: JPG, PNG, GIF, WEBP.");
        }

    } else {
        redirect('add-category.php', "Please select a valid image.");
    }
}

if (isset($_POST['update_category_btn'])) {
    $category_id = $_POST['edit_category_id'];
    $name = mysqli_real_escape_string($con, $_POST['edit_name']);
    $slug = mysqli_real_escape_string($con, $_POST['edit_slug']);
    $description = mysqli_real_escape_string($con, $_POST['edit_description']);
    $status = isset($_POST['edit_status']) ? '1' : '0';
    $popular = isset($_POST['edit_popular']) ? '1' : '0';
    $old_image = $_POST['old_image'];

    $new_image = $_FILES['image']['name'];
    $image_filename = $old_image;

    if (!empty($new_image)) {
        $image_ext = pathinfo($new_image, PATHINFO_EXTENSION);
        $image_filename = time() . '.' . $image_ext;
        $image_tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_tmp, '../uploads/' . $image_filename);

        // Delete old image
        if (file_exists('../uploads/' . $old_image)) {
            unlink('../uploads/' . $old_image);
        }
    }

    $update_query = "UPDATE categories SET 
        name='$name',
        slug='$slug',
        description='$description',
        status='$status',
        popular='$popular',
        image='$image_filename'
        WHERE id='$category_id'";

    $update_run = mysqli_query($con, $update_query);

    if ($update_run) {
        $_SESSION['message'] = "Category updated successfully";
    } else {
        $_SESSION['message'] = "Failed to update category";
    }

    header('Location: all-categories.php');
    exit();
}


// DELETE CATEGORY
if (isset($_POST['delete_category_btn'])) {
    $category_id = mysqli_real_escape_string($con, $_POST['category_id']);

    // First, get image name
    $image_query = "SELECT image FROM categories WHERE id='$category_id'";
    $image_result = mysqli_query($con, $image_query);
    $row = mysqli_fetch_assoc($image_result);
    $image_path = "../uploads/" . $row['image'];

    // Delete image from uploads folder
    if (file_exists($image_path)) {
        unlink($image_path);
    }

    // Delete from database
    $delete_query = "DELETE FROM categories WHERE id='$category_id'";
    $delete_result = mysqli_query($con, $delete_query);

    if ($delete_result) {
        $_SESSION['message'] = "Category deleted successfully";
    } else {
        $_SESSION['message'] = "Failed to delete category";
    }
    header("Location: all-categories.php");
    exit();
}

//Add Products
if (isset($_POST['add_products_btn'])) {
    $category_id = mysqli_real_escape_string($con, $_POST['category_id']);
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $slug = mysqli_real_escape_string($con, $_POST['slug']);
    $small_description = mysqli_real_escape_string($con, $_POST['small_description']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $original_price = mysqli_real_escape_string($con, $_POST['original_price']);
    $selling_price = mysqli_real_escape_string($con, $_POST['selling_price']);
    $qty = mysqli_real_escape_string($con, $_POST['qty']);
    $status = isset($_POST['status']) ? "1" : "0";
    $trending = isset($_POST['trending']) ? "1" : "0";

    $check_query = "SELECT * FROM products WHERE name = ? OR slug = ?";
    $check_stmt = mysqli_prepare($con, $check_query);
    mysqli_stmt_bind_param($check_stmt, "ss", $name, $slug);
    mysqli_stmt_execute($check_stmt);
    $result = mysqli_stmt_get_result($check_stmt);

    if (mysqli_num_rows($result) > 0) {
        redirect('add-products.php', "Category with the same name or slug already exists!");
        exit();
    }
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = $_FILES['image']['name'];
        $image_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));

        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($image_ext, $allowed_ext)) {
            $filename = time() . '.' . $image_ext;
            $path = "../uploads/" . $filename;

            $query = "INSERT INTO products (category_id, name, slug, small_description, description, original_price, selling_price, qty, status, trending, image)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($con, $query);
            mysqli_stmt_bind_param($stmt, "issssddisss",$category_id, $name, $slug,$small_description, $description, $original_price, $selling_price, $qty, $status, $trending, $filename);

            if (mysqli_stmt_execute($stmt)) {
                move_uploaded_file($_FILES['image']['tmp_name'], $path);
                redirect('add-products.php', "Product added successfully!");
            } else {
                redirect('add-products.php', "Database error: Failed to insert product.");
            }

        } else {
            redirect('add-products.php', "Invalid image format. Allowed: JPG, PNG, GIF, WEBP.");
        }

    } else {
        redirect('add-products.php', "Please select a valid image.");
    }
}

if (isset($_POST['update_product_btn'])) {
    $product_id = $_POST['edit_product_id'];
    $category_id = $_POST['edit_category_id'];
    $name = mysqli_real_escape_string($con, $_POST['edit_name']);
    $slug = mysqli_real_escape_string($con, $_POST['edit_slug']);
    $small_description = mysqli_real_escape_string($con, $_POST['edit_small_description']);
    $description = mysqli_real_escape_string($con, $_POST['edit_description']);
    $original_price = mysqli_real_escape_string($con, $_POST['edit_original_price']);
    $selling_price = mysqli_real_escape_string($con, $_POST['edit_selling_price']);
    $qty = mysqli_real_escape_string($con, $_POST['edit_qty']);
    $status = isset($_POST['edit_status']) ? '1' : '0';
    $trending = isset($_POST['edit_trending']) ? '1' : '0';
    $old_image = $_POST['old_image'];

    $new_image = $_FILES['image']['name'];
    $image_filename = $old_image;

    if (!empty($new_image)) {
        $image_ext = pathinfo($new_image, PATHINFO_EXTENSION);
        $image_filename = time() . '.' . $image_ext;
        $image_tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_tmp, '../uploads/' . $image_filename);

        if (file_exists('../uploads/' . $old_image)) {
            unlink('../uploads/' . $old_image);
        }
    }

    $update_query = "UPDATE products SET 
        category_id='$category_id',
        name='$name',
        slug='$slug',
        small_description='$small_description',
        description='$description',
        original_price='$original_price',
        selling_price='$selling_price',
        qty='$qty',
        status='$status',
        trending='$trending',
        image='$image_filename'
        WHERE id='$product_id'";

    $update_run = mysqli_query($con, $update_query);

    if ($update_run) {
        $_SESSION['message'] = "Product updated successfully";
    } else {
        $_SESSION['message'] = "Failed to update product";
    }

    header('Location: all-products.php');
    exit();
}

if (isset($_POST['delete_product_btn'])) {
    $product_id = mysqli_real_escape_string($con, $_POST['product_id']);

    $image_query = "SELECT image FROM products WHERE id='$product_id'";
    $image_result = mysqli_query($con, $image_query);
    $row = mysqli_fetch_assoc($image_result);
    $image_path = "../uploads/" . $row['image'];

    if (file_exists($image_path)) {
        unlink($image_path);
    }

    $delete_query = "DELETE FROM products WHERE id='$product_id'";
    $delete_result = mysqli_query($con, $delete_query);

    if ($delete_result) {
        $_SESSION['message'] = "Product deleted successfully";
    } else {
        $_SESSION['message'] = "Failed to delete product";
    }

    header("Location: all-products.php");
    exit();
}

if(isset($_POST['update_order_btn'])){
    $tracking_no = $_POST['tracking_no'];
    $order_status = $_POST['order_status'];
    
    $updateOrder_query = "UPDATE orders SET status = '$order_status' WHERE tracking_no = '$tracking_no'";
    $updateOrder_query_run = mysqli_query($con, $updateOrder_query);

    if($updateOrder_query_run){
        $_SESSION['message'] = "Status updated successfully";
    } else {
        $_SESSION['message'] = "Failed to update status";
    }

    if($updateOrder_query_run){
        redirect('view-order.php?t=' . $tracking_no, "Status updated successfully");
    } else {
        redirect('view-order.php?t=' . $tracking_no, "Failed to update status");
    }
}




?>
