
<?php

    include('../includes/connection.php');
    include('../functions/common.php');
    // session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Area</title>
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
     <!-- <link rel="stylesheet" href=".../style.css"> -->
      <style>
       
  .logo{
    width: 5%;
    height: 5%;
    border-radius: 10px;  
  } 
  .admin-img{
    width:100px;
    height:100px;
  }
  .footer{
    position:absolute;
    bottom:0px;
    width: 100%;
  }
  body{
    overflow-x:hidden;
  }
  .img_setting{
    width: 100px;
  }
      </style>
</head>
<body>

    <div class="container-fluid p-0">

      <!-- first child  -->
      <nav class="navbar navbar-expand-lg navbar-light bg-info">
        <div class="container-fluid">
          <img src="../images/cart.png" alt="pic" class = "logo">
            <nav class="navbar navbar-expand-lg">
              <ul class= "navbar-nav">
                <li class= "nav-item">
                  <a href="" class="nav-link">Welcome Guest</a>
                </li>
              </ul>
            </nav>
        </div>
      </nav>



      <!-- second child  -->
       <div class="bg-light mt-2">
        <h3 class="text-center">Manage Details</h3>
       </div>

      <!-- third child  -->
       <div class="row">
        <div class="col-md-12 bg-secondary p-1 d-flex align-items-center ">
          <div class = "p-3">
            <a href=""><img src="../images/admin.avif" alt="pic" class = "admin-img"/></a>
            <p class="text-center text-light">Admin Name</p>
          </div>
          <div class="button text-center">

          <button class = "mb-4"><a href="insert_products.php" class="nav-link bg-info text-light my-1">Insert Products</a></button>
          <button><a href="index.php?view_products" class="nav-link bg-info text-light my-1">View Products</a></button>
          <button><a href="index.php?insert_category" class="nav-link bg-info text-light my-1">Insert Categories</a></button>
          <button><a href="index.php?view_categories" class="nav-link bg-info text-light my-1">View Category</a></button>
          <button><a href="index.php?insert_brand" class="nav-link bg-info text-light my-1">Insert Brands</a></button>
          <button><a href="index.php?view_brand" class="nav-link bg-info text-light my-1">View Brand</a></button>
          <button><a href="index.php?list_orders" class="nav-link bg-info text-light my-1">All Orders</a></button>
          <button><a href="index.php?list_payments" class="nav-link bg-info text-light my-1">All Payments</a></button>
          <button><a href="index.php?list_users" class="nav-link bg-info text-light my-1">List Users</a></button>
          <button><a href="index.php?admin_logout" class="nav-link bg-info text-light my-1">Logout</a></button>
         
          
          </div>


        </div>
       </div>
    </div>

    <div class="container">
      <?php

      
      if(isset($_GET['insert_category'])){
        include('insert_categories.php');
      }

      if(isset($_GET['insert_brand'])){
        include('insert_brands.php');
      }

      if(isset($_GET['view_products'])){
        include('view_products.php');
      }

      if(isset($_GET['edit_product'])){
        include('edit_product.php');
      }

      if(isset($_GET['delete_product'])){
        include('delete_product.php');
      }

      if(isset($_GET['view_categories'])){
        include('view_categories.php');
      }

      if(isset($_GET['view_brand'])){
        include('view_brand.php');
      }

      if(isset($_GET['edit_categories'])){
        include('edit_categories.php');
      }

       if(isset($_GET['edit_brand'])){
        include('edit_brand.php');
      }

       if(isset($_GET['delete_categories'])){
        include('delete_categories.php');
      }

       if(isset($_GET['delete_brands'])){
        include('delete_brands.php');
      }

        if(isset($_GET['list_orders'])){
        include('list_orders.php');
      }

        if(isset($_GET['delete_order'])){
        include('delete_order.php');
      }

         if(isset($_GET['list_payments'])){
        include('list_payments.php');
      }

        if(isset($_GET['delete_payment'])){
        include('delete_payment.php');
      }

        if(isset($_GET['list_users'])){
        include('list_users.php');
      }

        if(isset($_GET['delete_user'])){
        include('delete_users.php');
      }

        if(isset($_GET['admin_logout'])){
        include('admin_logout.php');
      }
    
      ?>
    </div>
    
<!-- footer -->
  <?php include('../includes/footer.php'); ?>


    <!-- javascript link bootstrap  -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"
    ></script>
</body>
</html>