<?php include('../includes/connection.php')?>
<?php include('../functions/common.php')?>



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
        <h2 class= "text-center">User Registration Form</h2>
        <div class="row d-flex align-item-center justify-content-center">
            <div class="col-lg-12 col-xl-6">
                <form action="" method="post" enctype="multipart/form-data">
                        <!-- for username field -->
                    <div class="form-outline mb-4">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name ="username" class="form-control" placeholder="Enter user name"
                    autocomplete="off" required>
                    </div>
                         <!-- for email field -->
                    <div class="form-outline mb-4">
                    <label for="user_email" class="form-label">Email</label>
                    <input type="email" id="user_email" name ="user_email" class="form-control" placeholder="Enter User Email"
                    autocomplete="off" required>
                    </div>
                         <!-- for image field -->
                    <div class="form-outline mb-4">
                    <label for="user_image" class="form-label">User Image</label>
                    <input type="file" id="user_image" name ="user_image" class="form-control" required>
                    </div>
                           <!-- for password field -->
                    <div class="form-outline mb-4">
                    <label for="user_password" class="form-label">Password</label>
                    <input type="password" id="user_password" name ="user_password" class="form-control" placeholder="Enter your password"
                    autocomplete="new-password" required>
                    </div>
                            <!-- for password field -->
                    <div class="form-outline mb-4">
                    <label for="user_rpassword" class="form-label">Confirm Password</label>
                    <input type="password" id="user_rpassword" name ="user_rpassword" class="form-control" placeholder="Retype your password"
                    autocomplete="new-password" required>
                    </div>

                         <!-- for address field -->
                    <div class="form-outline mb-4">
                    <label for="user_address" class="form-label">Address</label>
                    <input type="text" id="user_address" name ="user_address" class="form-control" placeholder="Enter your address..."
                    autocomplete="off" required>
                    </div>

                        <!-- for contact field -->
                    <div class="form-outline mb-4">
                    <label for="user_mobile" class="form-label">Contact</label>
                    <input type="text" id="user_mobile" name ="user_mobile" class="form-control" placeholder="Enter your number..."
                    autocomplete="off" required>
                    </div>

                    <div class="mt-2 mb-4">
                        <input type="submit" class="bg-info border-0 my-2 py-2 px-3" value = "Register" name="user_register">
                        <p class="small fw-bold">Already have an account ? <a href="user_login.php" class="text-danger">Login</a></p>
                    </div>

                </form>
            </div>
        </div>
    </div>
</body>
</html>


<!-- php code for data insertion  -->

<?php

    // if register button is click 
    if (isset($_POST['user_register'])) {
        // getting all input values 
        $username = $_POST['username'];
        $user_email = $_POST['user_email'];
        $user_password = $_POST['user_password'];
        $hash_password =password_hash($user_password,PASSWORD_DEFAULT);
        $user_rpassword = $_POST['user_rpassword'];
        $user_address = $_POST['user_address'];
        $user_mobile = $_POST['user_mobile'];
        $user_ip = getUserIP();
        $user_image = $_FILES['user_image']['name'];
        $user_image_tmp = $_FILES['user_image']['tmp_name'];


        // select query for duplicate entry removing

        $select_query = "SELECT * FROM `user_table` where username = '$username' or user_email = '$user_email'";
        $execute_select =mysqli_query($conn,$select_query);
        $row_result =mysqli_num_rows($execute_select);
        if ($row_result > 0) {
             echo "<script>alert('Alrady have this record try again!')</script>";

        } else if($user_password !=$user_rpassword){
            echo "<script>alert('Password do not match!')</script>";

        } 
        
        else {

            // for inserting data 
            move_uploaded_file($user_image_tmp,"./user_images/$user_image");
        $insert_data = "INSERT INTO `user_table`(username,user_email,user_password,user_image,user_ip,user_address,user_mobile)
        VALUES('$username','$user_email','$hash_password','$user_image','$user_ip','$user_address','$user_mobile')";
        $execute_query_result = mysqli_query($conn,$insert_data);
        // if ($execute_query_result) {
        //     echo "<script>alert('data inserted successfully')</script>";
        // }

        }

        // checking cart items 

        $selecting_cart = "SELECT * FROM `cart` where ip_address = '$user_ip'";
        $exect_select =mysqli_query($conn,$selecting_cart);
        $row_carts = mysqli_num_rows($exect_select);
        if ($row_carts > 0) {
                $_SESSION['username'] = $username;
                echo "<script>alert('You Have Items in Cart')</script>";
                echo "<script>window.open('checkout.php', '_self')</script>";

        } else{
                
                echo "<script>window.open('../index.php','_self')</script>";

        }

      
    }



?>