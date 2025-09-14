<?php 
    include('../includes/connection.php');
    include('../functions/common.php');
    session_start();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>    <!-- bootsrap link -->
       <link
       href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
       rel="stylesheet"
       integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
       crossorigin="anonymous"
     />
       <!-- font awesome link -->
     
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
      integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer">

      <style>
        .body{
            overflow: hidden;
        }
        .img_setting{
            /* width: 80%; */
        }
      </style>

</head>
<body class = "bg-light">
    <div class="container_fluid m-3">
        <h3 class = "text-center text-info mb-5">Admin Login Form</h3>
        <div class="row d-flex justify-content-center align-items-center">
            <div class="col-lg-6 col-xl-5">
                <img src="../images/admin.avif" alt="admin picture" class ="img_setting">
            </div>
            <div class="col-lg-6 col-xl-5">
                <form action="" method="post">

                    <div class="form-outline mb-3">
                        <label for="username" class = "form-label">Username</label>
                        <input type="text" name = "username" id = "username" class = "form-control" 
                        placeholder = "Enter your name" required autocomplete ="off">
                    </div>


                     <div class="form-outline mb-3">
                        <label for="user_password" class = "form-label">Password</label>
                        <input type="password" name = "user_password" id = "user_password" class = "form-control" 
                        placeholder = "Enter your password" required autocomplete ="new-password">
                    </div>

                    

                   <div>
                    <input type="submit" value = "Login" class = "bg-info py-2 px-3 border-0" name = "admin_login">
                    <p class = "small mt-2 fw-bold">Don't you have an account ? <a href="admin_registration.php" class ="text-danger">Register</a></p>
                   </div>
                    
                </form>
            </div>
        </div>
    </div>
</body>
</html>


<?php
if (isset($_POST['admin_login'])) {
    $username = $_POST['username'];
    $user_password = $_POST['user_password'];

    // Fetch user record
    $query = "SELECT * FROM `admin_table` WHERE admin_name = '$username'";
    $result = mysqli_query($conn, $query);
    $row_count = mysqli_num_rows($result);

    if ($row_count === 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($user_password, $row['admin_password'])) {
            $_SESSION['username'] = $username;
            echo "<script>alert('Login Successfully')</script>";
            echo "<script>window.open('index.php','_self')</script>";
        } else {
            echo "<script>alert('Invalid username or password')</script>";
        }
    } else {
        echo "<script>alert('User Not Found ')</script>";
    }
}

?>


