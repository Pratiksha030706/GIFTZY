<?php 
    include('../includes/connection.php');
    include('../functions/common.php');


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>    <!-- bootsrap link -->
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
        <h3 class = "text-center text-info mb-5">Admin Registration Form</h3>
        <div class="row d-flex justify-content-center">
            <div class="col-lg-6 col-xl-5">
                <img src="../images/admin.avif" alt="admin picture" class ="img_setting mt-5">
            </div>
            <div class="col-lg-6 col-xl-5">
                <form action="" method="post">

                    <div class="form-outline mb-3">
                        <label for="username" class = "form-label">Username</label>
                        <input type="text" name = "username" id = "username" class = "form-control" 
                        placeholder = "Enter your name" required>
                    </div>

                     <div class="form-outline mb-3">
                        <label for="user_email" class = "form-label">Email</label>
                        <input type="email" name = "user_email" id = "user_email" class = "form-control" 
                        placeholder = "Enter your email" required>
                    </div>

                     <div class="form-outline mb-3">
                        <label for="user_password" class = "form-label">Password</label>
                        <input type="password" name = "user_password" id = "user_password" class = "form-control" 
                        placeholder = "Enter your password" required>
                    </div>

                     <div class="form-outline mb-3">
                        <label for="confirm_password" class = "form-label">Confirm password</label>
                        <input type="password" name = "confirm_password" id = "confirm_password" class = "form-control" 
                        placeholder = "Confirm Password" required>
                    </div>

                   <div>
                    <input type="submit" value = "Register" class = "bg-info py-2 px-3 border-0" name = "admin_registeration">
                    <p class = "small mt-2 fw-bold">Do you already have an account ? <a href="admin_login.php" class ="text-danger">Login</a></p>
                   </div>
                    
                </form>
            </div>
        </div>
    </div>
</body>
</html>


<?php 

    if (isset($_POST['admin_registeration'])){
        $username = $_POST['username'];
        $user_email = $_POST['user_email'];
        $user_password = $_POST['user_password'];
        $confirm_password = $_POST['confirm_password'];

        // password confirm verify 
        if ($user_password != $confirm_password) {
            echo "<script>alert('Password not match')</script>";
            exit();
        }

        // password hashing 
        $hashed_password = password_hash($user_password,PASSWORD_DEFAULT);


        // check already register or not 
        $select_query ="SELECT * FROM `admin_table` where admin_name = '$username' or admin_email = '$user_email'";
        $run_select_query =mysqli_query($conn,$select_query);
        $row_count =mysqli_num_rows($run_select_query);
        if ($row_count > 0) {
            echo "<script>alert('Already Registered')</script>";
            echo "<script>window.open('admin_registration.php','_self')</script>";
        }else {

                    // insert data into database 
        $insert_data = "INSERT INTO `admin_table`(admin_name,admin_email,admin_password)values('$username','$user_email','$hashed_password')";
        $run_insert_query=mysqli_query($conn,$insert_data);
        if ($run_insert_query) {
            echo "<script>alert('Registered Successfully')</script>";
            echo "<script>window.open('admin_login.php','_self')</script>";
            exit();
        }else{
            echo "<script>alert('Error: Could not register.');</script>";

        }
        }

    
    }



?>