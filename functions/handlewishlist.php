<?php 
session_start();
include('../config/dbcon.php');

if(!isset($_SESSION['auth_user']['user_id'])){
    echo "Please login to continue!";
    exit();
}

$user_id = intval($_SESSION['auth_user']['user_id']);

if(isset($_POST['scope']) && $_POST['scope'] == "add"){

    $prod_id = isset($_POST['prod_id']) ? intval($_POST['prod_id']) : 0;

    if($prod_id > 0){

        $check_query = "SELECT * FROM wishlist WHERE prod_id = '$prod_id' AND user_id = '$user_id'";
        $check_run = mysqli_query($con, $check_query);

        if(mysqli_num_rows($check_run) > 0){
            echo "Product already in wishlist";
        } else {
            $insert_query = "INSERT INTO wishlist (user_id, prod_id) VALUES ('$user_id', '$prod_id')";
            if(mysqli_query($con, $insert_query)){
                echo "Product added to wishlist successfully!";
            } else {
                echo "Something went wrong while adding the product!";
            }
        }

    } else {
        echo "Invalid product!";
    }

} else {
    echo "No action specified!";
}
?>
