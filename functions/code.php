<?php
session_start();
include(__DIR__ . '/userfunctions.php');
include(__DIR__ . '/../config/dbcon.php');

if(!isset($_SESSION['auth']) || !isset($_SESSION['auth_user']['user_id'])){
    echo "Please login to continue!";
    exit();
}

$user_id = intval($_SESSION['auth_user']['user_id']);

if(isset($_POST['action'])){
    $action = $_POST['action'];

    if($action == 'update_qty'){
        $cart_id    = intval($_POST['cart_id']);
        $product_id = intval($_POST['product_id']);
        $qty        = isset($_POST['qty']) ? intval($_POST['qty']) : 0;

        $maxQty = getProductQty('products', $product_id);
        if($qty > $maxQty) $qty = $maxQty;
        if($qty < 1) $qty = 1;

        $update_query = "UPDATE carts SET prod_qty='$qty' WHERE id='$cart_id' AND user_id='$user_id'";
        echo mysqli_query($con, $update_query) ? "Quantity updated successfully!" : "Something went wrong while updating quantity!";
    }

    elseif($action == 'delete'){
        $cart_id = intval($_POST['cart_id']);
        $delete_query = "DELETE FROM carts WHERE id='$cart_id' AND user_id='$user_id'";
        echo mysqli_query($con, $delete_query) ? "Product deleted successfully!" : "Something went wrong while deleting!";
    }

    elseif($action == 'delete_wishlist'){
        $wishlist_id = intval($_POST['wishlist_id']);
        $delete_query = "DELETE FROM wishlist WHERE id='$wishlist_id' AND user_id='$user_id'";
        echo mysqli_query($con, $delete_query) ? "Item removed successfully!" : "Something went wrong while deleting wishlist item!";
    }

    else {
        echo "Invalid action!";
    }
} else {
    echo "No action specified!";
}
