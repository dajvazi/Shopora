<?php 
include __DIR__ . '/../config/dbcon.php';

    function getAll($tablename){
        global $con;
        $query = "SELECT * FROM $tablename";

        return $query_run = mysqli_query($con,$query);

    }

    function getAllActive($tablename){
        global $con;
        $query = "SELECT * FROM $tablename WHERE status = '0'";

        return $query_run = mysqli_query($con,$query);

    }

    function getIdActive($tablename, $id){
        global $con;
        $query = "SELECT * FROM $tablename WHERE status = '0' AND id='$id'";

        return $query_run = mysqli_query($con,$query);

    }

    function getSlugActive($tablename, $slug){
        global $con;
        $query = "SELECT * FROM $tablename WHERE status = '0' AND slug='$slug' LIMIT 1";
        return $query_run = mysqli_query($con,$query);
    }

    function getProductQty($table, $id){
        global $con;
    
        $id = intval($id);
        $query = "SELECT qty FROM $table WHERE id='$id' LIMIT 1";
    
        $result = mysqli_query($con, $query);
    
        if(mysqli_num_rows($result) > 0){
            $row = mysqli_fetch_assoc($result);
            
            return intval($row['qty']); 
        } else {
            echo "No product found with ID $id in table $table";
            return 0; 
        }
    }

    function getCartCounter($user_id){
        global $con;
        $query = "SELECT COUNT(*) AS total FROM carts WHERE prod_qty > 0 AND user_id ='$user_id'";
        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($result);

        return $row['total'];
    }

    function getWishlistCounter($user_id){
        global $con;
        $query = "SELECT COUNT(*) AS total FROM wishlist WHERE user_id ='$user_id'";
        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($result);

        return $row['total'];
    }
    

    function getProdByCategory($category_id){
        global $con;
        $query = "SELECT * FROM products WHERE status = '0' AND category_id='$category_id'";
        return $query_run = mysqli_query($con,$query);
    }

    function getRelatedProd($category_id,$current_id){
        global $con;
        $query = "SELECT * FROM products WHERE category_id = '$category_id' AND id != '$current_id' AND status = 0 LIMIT 4";
        return $query_run = mysqli_query($con,$query);
    }

    function getCartItems(){
        global $con;
        $userId = $_SESSION['auth_user']['user_id'];
        $query = "SELECT c.id as cid, c.prod_id, c.prod_qty, p.id as pid, p.name, p.image, p.selling_price, p.qty
                    FROM carts c, products p WHERE c.prod_id = p.id AND c.user_id = '$userId' ORDER BY c.id DESC";

        return $query_run = mysqli_query($con,$query);
    
    }

    function getWishlistItems(){
        global $con;
        $userId = $_SESSION['auth_user']['user_id'];
        $query = "SELECT w.id as wid, w.prod_id, p.id as pid, p.name, p.image,p.slug, p.selling_price, p.trending
                    FROM wishlist w, products p Where w.prod_id = p.id and w.user_id = '$userId'";

        return $query_run = mysqli_query($con,$query);
    }

    function getOrders(){
        global $con;
        $userId = $_SESSION['auth_user']['user_id'];

        $query = "SELECT * FROM orders WHERE user_id = '$userId' ORDER BY id DESC";
        return $query_run = mysqli_query($con,$query);
    }

    function getById($table, $id){
        global $con;
        $query = "SELECT * FROM $table WHERE id ='$id' ";
        return $query_run = mysqli_query($con,$query);
    
    }

    function redirect($url, $message){
        $_SESSION['message'] = $message;
        header('Location:'.$url);
        exit();
    }

    function checkTrackingNoValid($tracking_no){
        global $con;
        $userId = $_SESSION['auth_user']['user_id'];

        $query = "SELECT * FROM orders WHERE user_id = '$userId' AND tracking_no = '$tracking_no'";
        return mysqli_query($con,$query);
    }

    function getActiveCategories(){
        global $con;
        $query = "SELECT * FROM categories WHERE status = '0' LIMIT 4";
        return mysqli_query($con, $query);
    }

    function getTrendingProducts(){
        global $con;
        $query = "SELECT * FROM products WHERE trending = '1' ORDER BY id DESC LIMIT 4";
        return mysqli_query($con, $query);
    }

    

?>