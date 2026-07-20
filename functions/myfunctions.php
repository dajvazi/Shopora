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

    function getOrders(){
        global $con;

        $query = "SELECT *FROM orders WHERE status ='0'";
        return $query_run = mysqli_query($con,$query);
    }
    function getOrdersHistory(){
        global $con;

        $query = "SELECT *FROM orders WHERE status !='0'";
        return $query_run = mysqli_query($con,$query);
    }

    function checkTrackingNoValid($tracking_no){
        global $con;

        $query = "SELECT * FROM orders WHERE tracking_no = '$tracking_no'";
        return mysqli_query($con,$query);
    }


?>