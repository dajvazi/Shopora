<?php 
session_start();
include('../config/dbcon.php');

if(!isset($_SESSION['auth_user']['user_id'])){
    echo "Please login to continue!";
    exit();
}

if(isset($_POST['scope'])){
    $scope = $_POST['scope'];

    switch ($scope) {
        case "add":
            $prod_id = intval($_POST['prod_id']);
            $prod_qty = intval($_POST['inputQty']);
            $user_id = intval($_SESSION['auth_user']['user_id']);

            if($prod_id > 0 && $prod_qty > 0){

                $check_existing_cart = "SELECT * FROM carts WHERE prod_id ='$prod_id' AND user_id = '$user_id'";
                $check_existing_cart_run = mysqli_query($con,$check_existing_cart);

                if(mysqli_num_rows($check_existing_cart_run) > 0){

                    echo "Products already in cart";

                }else{
                    $insert_query = "INSERT INTO carts (user_id, prod_id, prod_qty) VALUES ('$user_id', '$prod_id', '$prod_qty')";
                    $insert_query_run = mysqli_query($con, $insert_query);

                    if($insert_query_run){
                        echo "Product added to cart successfully!";
                        ?>
                        <?php
                    }else{
                        echo "Something went wrong while adding the product!";
                        ?>
                        <?php
                    }
                }

            }else{
                echo "Invalid product or quantity!";
            }
            break;

        default:
            echo "Invalid action!";
    }
}else{
    echo "No action specified!";
}
    
?>
