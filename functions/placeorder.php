<?php
session_start();
include('../config/dbcon.php');
require_once ('userfunctions.php');


if(isset($_SESSION['auth']))
{
    if(isset($_POST['placeOrderBtn'])){
        $name = mysqli_real_escape_string($con,$_POST['name']);
        $email = mysqli_real_escape_string($con,$_POST['email']);
        $phone = mysqli_real_escape_string($con,$_POST['phone']);
        $postalcode = mysqli_real_escape_string($con,$_POST['postalcode']);
        $address = mysqli_real_escape_string($con,$_POST['address']);
        $payment_mode = mysqli_real_escape_string($con,$_POST['payment_mode']);
        $payment_id = mysqli_real_escape_string($con,$_POST['payment_id']);

        $tracking_no = "phpecom".rand(1111,9999).substr($phone,2);
        $user_id = $_SESSION['auth_user']['user_id'];

        $cartItems = getCartItems();
        $total_price = 0;
        foreach ($cartItems as $citem) {
            $total_price += $citem['selling_price'] * $citem['prod_qty'];
        }

        $insert_query = "INSERT INTO orders (tracking_no, user_id, name, email, phone, address, postalcode, total_price, payment_mode, payment_id)
                    VALUES ('$tracking_no', '$user_id', '$name', '$email', '$phone', '$address', '$postalcode', '$total_price', '$payment_mode', '$payment_id')";
        $insert_query_run = mysqli_query($con, $insert_query);

        if ($insert_query_run) {
            $order_id = mysqli_insert_id($con);
            foreach ($cartItems as $citem) 
            {
                $prod_id = $citem['prod_id'];
                $prod_qty = $citem['prod_qty'];
                $price = $citem['selling_price'];

                $insert_items_query = "INSERT INTO order_items (order_id, prod_id, qty, price) VALUES ('$order_id', '$prod_id', '$prod_qty','$price')";
                $insert_items_query_run = mysqli_query($con,$insert_items_query);

                $product_query = "SELECT * FROM products WHERE id ='$prod_id' LIMIT 1";
                $product_query_run = mysqli_query($con,$product_query);

                $productData = mysqli_fetch_array($product_query_run); 

                $current_qty = $productData['qty'];
                $productStock = $productData['name'];
                if($current_qty > 0){
                    $new_qty = $current_qty - $prod_qty;

                    $updateQty_query = "UPDATE products SET qty ='$new_qty' WHERE id='$prod_id' ";
                    $updateQty_query_run = mysqli_query($con,$updateQty_query);
                }else{
                    $_SESSION['message'] = "There's no $productStock left in stock!";
                }


            }

            $deletedCartQuery = "DELETE FROM carts WHERE user_id ='$user_id' ";
            $deletedCartQuery_run = mysqli_query($con,$deletedCartQuery);


            $_SESSION['message'] = "Order placed successfully!";
            header('Location: ../my-orders.php');
            die();
        }
    }
}
else {
    header('Location: ../index.php');
}

?>