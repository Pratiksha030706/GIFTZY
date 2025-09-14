
<?php

    include('../includes/connection.php');
    include('../functions/common.php');
    session_start();

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ecommerce Website -User profile</title>
    <!-- bootsrap link -->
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
      referrerpolicy="no-referrer"
    />

    <!-- css file link -->
     <link rel="stylesheet" href="../style.css">
     <style>
       body{
            overflow-x:hidden;
        }
        .side_img{
            width: 90%;
            margin:auto;
            display:block;
            /* object-fit:contain; */
        }
        .user_pic{
          width: 100px;
          height: 100px;
        }
     </style>

  </head>
  <body>
  <div class="container-fluid p-0">

    <!-- fisrt child -->
    <nav class="navbar navbar-expand-lg navbar-light bg-info">
  <div class="container-fluid">
    <img src = "../images/cart.png" alt = "pic" class = "logo py-3"/>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="../index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../display_all.php">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="profile.php">My Account</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Contact</a>
        </li>

       
      </ul>
      <form class="d-flex" action="../search_product.php" method = "get">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name ="search_product">
        <input type="submit" class = "btn btn-outline-light" value = "Search" name = "search_product_data">
      </form>
    </div>
  </div>
</nav>


<!-- cart function  -->
 <?php
cart();

?>
<!-- second child  -->
 <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
    <ul class="navbar-nav me-0 text-white">
       

        <?php
        // for welcome name
                if (!isset($_SESSION['username'])) {
            echo "

                 <li class='nav-item'>
                <a class='nav-link' href='user_login.php'>Welcome Guest</a>
                </li> ";
          }else{

            echo "
                <li class='nav-item'>
                <a class='nav-link' href='#'>Welcome ".$_SESSION['username']."</a>
                </li>
                ";
          }

          // for user login
          if (!isset($_SESSION['username'])) {
            echo "

                <li class='nav-item'>
                <a class='nav-link' href='user_login.php'>Login</a>
                </li> ";
          }else{

            echo "
                <li class='nav-item'>
                <a class='nav-link' href='logout.php'>Logout</a>
                </li>";
          }

        
        ?>
    
    </ul>
 </nav>


 <!-- third child -->
 <div class = "text-center mt-2">
  <h3>Hidden Store</h3>
  <p>Communications is at the heart of e-commerce and community</p>
 </div>

 <div class="row">

    <div class="col-md-2">
          <nav class="navbar-nav text-center bg-secondary" style = "height:100vh">
            <li class="nav-item bg-info ">
                <a href="#" class="nav-link text-light"><h4>Your Profile</h4></a>
            </li>
            <?php
            
            $username =$_SESSION['username'];
            $user_img_query = "SELECT * FROM  `user_table` where username = '$username' ";
            $user_image_run =mysqli_query($conn,$user_img_query);
            $user_image_result =mysqli_fetch_array($user_image_run);
            $row_result =$user_image_result['user_image'];
            echo "
                <li class='nav-item'>
                <img src='./user_images/$row_result' alt='pic here' class='side_img mt-4'>
                </li>
            
            ";
            ?>
             <li class="nav-item">
                <a href="profile.php?my_orders" class="nav-link text-light">Pending Order </a>
            </li>
             <li class="nav-item">
                <a href="profile.php?edit_account" class="nav-link text-light">Edit Account </a>
            </li>
             <!-- <li class="nav-item">
                <a href="profile.php" class="nav-link text-light">My Account</a>
            </li> -->
             <li class="nav-item">
                <a href="profile.php?delete_account" class="nav-link text-light">Delete Account</a>
            </li>
             <li class="nav-item">
                <a href="logout.php" class="nav-link text-light">Logout</a>
            </li>

            
          </nav>
    </div>
    <div class="col-md-10 text-center">
           <?php get_order_details(); 
            if (isset($_GET['edit_account'])) {
              include('edit_account.php');
            }
             if (isset($_GET['my_orders'])) {
              include('my_orders.php');
            }
             if (isset($_GET['delete_account'])) {
              include('delete_account.php');
            }
           
           ?>
          
    </div>
   
    
  
 </div>



<!-- last child -->
 <!-- footer -->
<?php include('../includes/footer.php'); ?>
</div>
  








<!-- javascript link bootstrap  -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
