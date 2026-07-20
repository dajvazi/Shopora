<?php 
session_start();
include('../config/dbcon.php');
include('myfunctions.php');

if (isset($_POST['register_btn'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $confirmPassword = mysqli_real_escape_string($con, $_POST['confirmPassword']);

    // Check if email already exists
    $check_email_query = "SELECT email FROM users WHERE email = '$email'";
    $check_email_query_run = mysqli_query($con, $check_email_query);

    if(mysqli_num_rows($check_email_query_run) > 0){
        $_SESSION['message'] = "Email already exists!";
        header('Location: ../register.php');
        exit();
    }

    if ($password === $confirmPassword) {
        // Enkriptimi i fjalëkalimit
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $insert_query = "INSERT INTO users (name, email, phone, password) 
                         VALUES ('$name', '$email', '$phone', '$hashedPassword')";
        $insert_query_run = mysqli_query($con, $insert_query);

        if ($insert_query_run) {
            $_SESSION['message'] = "Registered Successfully!";
            header('Location: ../index.php');
            exit();
        } else {
            $_SESSION['message'] = "Registration Failed!";
            header('Location: ../register.php');
            exit();
        }
    } else {
        $_SESSION['message'] = "Passwords do not match!";
        header('Location: ../register.php');
        exit();
    }
}elseif (isset($_POST['login_btn'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    $login_query = "SELECT * FROM users WHERE email = '$email'";
    $login_query_run = mysqli_query($con, $login_query);

    if (mysqli_num_rows($login_query_run) > 0) {
        $userdata = mysqli_fetch_array($login_query_run);
        $storedHashedPassword = $userdata['password'];
        $role_as = $userdata['role_as'];

        if (password_verify($password, $storedHashedPassword)) {
            $_SESSION['auth'] = true;
            $_SESSION['auth_user'] = [
                'user_id' => $userdata['id'],
                'name' => $userdata['name'],
                'email' => $userdata['email']
            ];

            $_SESSION['role_as'] = $role_as;

            if($role_as == 1){
                redirect('../admin/index.php',"Welcome to Dashboard!");
            }else{
                $_SESSION['message'] = "Logged in successfully!";
                header('Location: ../index.php');
                exit();
            }


            
        } else {
            $_SESSION['message'] = "Invalid password!";
            header('Location: ../login.php');
            exit();
        }
    } else {
        $_SESSION['message'] = "Email not found!";
        header('Location: ../login.php');
        exit();
    }
}
?>  