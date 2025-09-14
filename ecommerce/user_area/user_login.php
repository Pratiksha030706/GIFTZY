<?php 
include('../includes/connection.php');
include('../functions/common.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}




?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce -User registration form</title>
      <!-- bootsrap link -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
      crossorigin="anonymous"
    />
    <style>
      
        body{
            overflow-x:hidden;
        }
      
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid mt-3">
        <h2 class= "text-center">Login Form</h2>
        <div class="row d-flex align-item-center justify-content-center mt-4 ">
            <div class="col-lg-12 col-xl-6">
                <form action="" method="post" enctype="multipart/form-data">
                        <!-- for username field -->
                    <div class="form-outline mb-4">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name ="username" class="form-control" placeholder="Enter user name"
                    autocomplete="off" required>
                    </div>
                  
                           <!-- for password field -->
                    <div class="form-outline mb-4">
                    <label for="user_password" class="form-label">Password</label>
                    <input type="password" id="user_password" name ="user_password" class="form-control" placeholder="Enter your password"
                    autocomplete="new-password" required>
                    </div>
                  

                    <div class="mt-2 mb-4">
                        <input type="submit" class="bg-info border-0 my-2 py-2 px-3" value = "Login" name = "user_login">
                        <p class="small fw-bold">Don't have an accont ? <a href="user_registration.php" class="text-danger">Register</a></p>
                    </div>

                </form>
            </div>
        </div>
    </div>
</body>
</html>


<!-- php code for login credentials -->
<?php

        if (isset($_POST['user_login'])) {
            $username =$_POST['username'];
            $user_password =$_POST['user_password'];

            // query for checking login record 
            $select_que = "SELECT * FROM `user_table` where username = '$username'";
            $run_query = mysqli_query($conn,$select_que);
            $rows_check = mysqli_num_rows($run_query);
            $row_data =mysqli_fetch_assoc($run_query);
            $user_ip = getUserIP();



            // for cart query 
            $select_cart_query = "SELECT * FROM `cart` where ip_address = '$user_ip'";
            $run_cart_query =mysqli_query($conn,$select_cart_query);
            $rows_cart =mysqli_num_rows($run_cart_query);
            if ($rows_check > 0) {
                $_SESSION['username'] = $username;
                if (password_verify($user_password,$row_data['user_password'])) {

                    // echo "<script>alert('Login Successfully')</script>";
                    if ($rows_check == 1 and $rows_cart == 0) {
                        $_SESSION['username'] = $username;
                        echo "<script>alert('Login Successfully')</script>";
                        echo "<script>window.open('profile.php','_self')</script>";
                    }else{
                        $_SESSION['username'] = $username;
                        echo "<script>alert('Login Successfully')</script>";
                        echo "<script>window.open('payment.php','_self')</script>";
                    }

                }else{

                    echo "<script>alert('Invalid credentials')</script>";

                }
            } else {

                    echo "<script>alert('Invalid credentials')</script>";

            }
        }


?>