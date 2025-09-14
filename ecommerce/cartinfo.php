
<?php

    include('./includes/connection.php');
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
        .cart_image{
            width: 80px;
            height: 80px;
        }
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
    <img src = "./images/cart.png" alt = "pic" class = "logo py-3"/>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="display_all.php">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./user_area/user_registration.php">Register</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="cartinfo.php"><i class="fa-solid fa-cart-shopping"></i><sup><?php cartCount(); ?></sup></a>
        </li>
     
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




          if (!isset($_SESSION['username'])) {
            echo "

                <li class='nav-item'>
                <a class='nav-link' href='./user_area/user_login.php'>Login</a>
                </li> ";
          }else{

            echo "
                <li class='nav-item'>
                <a class='nav-link' href='./user_area/logout.php'>Logout</a>
                </li>";
          }

        
        ?>
    </ul>
 </nav>


 <!-- third child -->
 <div class = "text-center mt-2">
  <h3>Giftzy</h3>
  <p>online platform from which you can get gifts for your loved once</p>
 </div>

<div class="container">
    <div class="row">
        <form action="" method="post">
        <table class="table table-bordered text-center">
            <!-- <thead>
                <tr>
                    <th>Product Title</th>
                    <th>Product Image</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Remove</th>
                    <th colspan ="2">Operations</th>
                </tr>
            </thead> -->
            <!-- <tbody> -->

            <?php

                global $conn;
                $total = 0;
                $get_id_address = getUserIP();
                $cart_query = "SELECT * FROM `cart` where ip_address = '$get_id_address' ";
                $cart_result = mysqli_query($conn,$cart_query);
                $result_count =mysqli_num_rows($cart_result);
                if ($result_count>0) {
                    echo "
                        <thead>
                <tr>
                    <th>Product Title</th>
                    <th>Product Image</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Remove</th>
                    <th colspan ='2'>Operations</th>
                </tr>
            </thead>
            <tbody>
                 
                    ";
                    
                while ($row =mysqli_fetch_array($cart_result)){
                $product_id = $row['product_id'];
                $product_query = "SELECT * FROM `products` where product_id = $product_id";
                $product_result = mysqli_query($conn,$product_query);
                while ($row_product_price =mysqli_fetch_array($product_result)) {
                    $product_price =array($row_product_price['product_price']);
                    $price_table =$row_product_price['product_price'];
                    $product_title =$row_product_price['product_title'];
                    $product_image =$row_product_price['product_image1'];
                    $product_value =array_sum($product_price);
                    $total += $product_value;

            ?>    
                 <tr>
                    <td><?php echo $product_title?></td>
                    <td><img src="./admin_area/product_images/<?php echo $product_image?>" alt="pic apple" class="cart_image"></td>
                    <td><input type="text" name = "qty" class ="form-control w-50 m-auto" ></td>
                    
                    <?php
                        $get_id_address = getUserIP();
                        if (isset($_POST['update_cart'])) {
                            $quantity= $_POST['qty'];
                            $update_query= "UPDATE `cart` set quantity = $quantity
                            where ip_address = '$get_id_address' ";
                            $query_result_updat =mysqli_query($conn,$update_query);
                            $total = $total * $quantity;
                        }

                         
                    ?> 
                    <td><?php echo $price_table?></td>
                    <td><input type="checkbox" name="removecart[]" value = <?php echo $product_id ?>></td>
                    <td>
                        <input type="submit" class="btn btn-primary " name ="update_cart" value = "Update Cart"/>
                       <input type="submit" class="btn btn-danger " name ="remove_cart" value = "Remove Cart"/>

                        
                        
                    </td>
                </tr>
                
            <?php    }}}
            else {
                echo "<h2 class = 'text-center text-danger'>Cart is empty</h2>";
            }
            ?>
                       
            </tbody>
        </table>
        
        <!-- subtotal -->
         <div class  ="d-flex mb-5">
            <?php
            
            global $conn;
            // $total = 0;
            $get_id_address = getUserIP();
            $cart_query = "SELECT * FROM `cart` where ip_address = '$get_id_address' ";
            $cart_result = mysqli_query($conn,$cart_query);
            $result_count =mysqli_num_rows($cart_result);
            if ($result_count>0){
                echo "
                
                          
            <h4 class='px-4'>Subtotal: <strong class = 'text-info'> $total /-</strong></h4>
            <input type='submit' class='bg-info px-3 py-2 mx-3 border-0' name ='continue_shopping' value = 'Continue Shopping'/>
            <button class = 'bg-secondary text-white border-0 py-2'><a href='user_area/checkout.php' class = 'text-light text-decoration-none'>Checkout</a></button>
                
                ";
            }
             else{
                echo "<input type='submit' class='bg-info px-3 py-2 mx-3 border-0' name ='continue_shopping' value = 'continue shopping'/>";
             }
             
             if(isset($_POST['continue_shopping'])) {
                echo "<script>window.open('index.php', '_self')</script>";
             }
            ?>
  
         </div>
         </form>
    </div>
</div>

<!-- remove cart function -->
 <?php
 function removefunc(){
      global $conn;
      if (isset($_POST['remove_cart'])) {
        foreach($_POST['removecart'] as $removeid){
          
          $delete_query = "DELETE from `cart` where product_id = $removeid";
          $run_query = mysqli_query($conn,$delete_query);
          if ($run_query) {
            // echo "<script>comfirm('are you sure?')</script>";
            echo "<script>window.open('index.php','_self')</script>";
          }
        }
      }
    
 }
   echo $runfunc = removefunc();
?>


<!-- last child -->
 <!-- footer -->
<?php include('includes/footer.php'); ?>
</div>
  








<!-- javascript link bootstrap  -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"
    ></script>
  </body>
</html>



                        
                