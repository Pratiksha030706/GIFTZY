
<?php

    include('includes/connection.php');
    include('functions/common.php');
    session_start();

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ecommerce Website</title>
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
     <link rel="stylesheet" href="style.css">
     <style>
     
       body{
            overflow-x:hidden;
        }
       
     </style>

  </head>
  <body>
  <div class="container-fluid p-0">

    <!-- fisrt child -->
    <nav class="navbar navbar-expand-lg navbar-light bg-info">
  <div class="container-fluid">
    <img src = "./images/cart.png" alt = "pic" class = "logo py-3 mx-2" />
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 ">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="display_all.php">Products</a>
        </li>
        <?php
          if (isset($_SESSION['username'])) {
            echo "
            <li class='nav-item'>
            <a class='nav-link' href='./user_area/profile.php'>My Account</a>
            </li>
            ";
          } else{
            echo "
            <li class='nav-item'>
            <a class='nav-link' href='./user_area/user_registration.php'>Register</a>
            </li>
            ";
          }
    
        
        
        ?>
        <!-- <li class="nav-item">
          <a class="nav-link" href="./user_area/user_registration.php">Register</a>
        </li> -->
        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="cartinfo.php"><i class="fa-solid fa-cart-shopping"></i><sup><?php cartCount(); ?></sup></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Total Price: <?php cart_total_price(); ?> /-</a>
        </li>
       
      </ul>
      <form class="d-flex" action = "search_product.php" method = "get">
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
                <a class='nav-link' href='./user_area/user_login.php'>Welcome Guest</a>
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
                <a class='nav-link' href='./user_area/checkout.php'>Login</a>
                </li> ";
          }else{

            echo "
                <li class='nav-item'>
                <a class='nav-link' href='./user_area/logout.php'>Logout</a>
                </li>";
          }

          // for admin panel
           if (!isset($_SESSION['username'])) {
            echo "

                <li class='nav-item'>
                <a class='nav-link' href='./admin_area/admin_login.php'>Admin Panel</a>
                </li> ";
          }
        
        ?>
    
    </ul>
 </nav>


 <!-- third child -->
 <div class = "text-center mt-2">
  <h3>Giftzy</h3>
  <p>online platform from which you can get gifts for your loved once</p>
 </div>

 <div class="row">

  <div class="col-md-10">
    <!-- products -->
    <div class="row">

    <?php
    

    cardFunc();
    getting_unique_category();
    getting_unique_brand();
    
    
    ?>

          

 

      </div>

    </div>

  <div class="col-md-2 bg-secondary p-0">
    <!-- sidenav -->
    <!-- Brands to be display -->
     <ul class="navbar-nav me-auto text-center">
      <li class="nav-item bg-info">
        <a href="" class ="nav-link text-light"><h4>Delivery Brands</h4></a>
      </li>
      <?php
      
       brandFunc();

      
      
      ?>



     </ul>

     <!-- Categorires to be display -->
     <ul class="navbar-nav me-auto text-center">
      <li class="nav-item bg-info">
        <a href="" class ="nav-link text-light"><h4>Categories</h4></a>
      </li>


      <?php
    
      categoryFunc();
     
      ?>

     </ul>
    
  </div>
 </div>



<!-- last child -->
 <!-- footer -->
<?php include('./includes/footer.php'); ?>
</div>
  








<!-- javascript link bootstrap  -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
