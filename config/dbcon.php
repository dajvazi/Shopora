<?php 

    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "phpecom1";
    $port = 3307;

    // Creating database connection
    $con = mysqli_connect($host,$username,$password,$database,$port);

    // Chect database connection
    if(!$con){
        die("Connection failed: ".mysqli_connect_error());
    }else{
        // echo "Connected successfully!";
    }

?>