<?php



// include('../includes/connection.php');


function cardFunc(){

    // cards php code 
      // running query
      
      global $conn;

      if (!isset($_GET['categories'])) {
        if (!isset($_GET['brand'])) {
        
    

      $sel_query = "SELECT * FROM `products` order by rand() limit 0,8";
      $res_query = mysqli_query($conn,$sel_query);
      while($row =mysqli_fetch_assoc($res_query)){
          $product_id = $row['product_id'];
          $product_title = $row['product_title'];
          $product_description = $row['product_description'];
          $product_price = $row['product_price'];
          $product_image1 = $row['product_image1'];
          $category_id= $row['category_id'];
          $brand_id = $row['brand_id'];
  
          echo "
  
              <div class='col-md-4 mb-4'>
              <div class='card h-100'>
              <img src='admin_area/product_images/$product_image1' class='card-img-top' alt='...'>
            
            <!-- Make card-body a flex column container -->
            <div class='card-body d-flex flex-column'>
              <h5 class='card-title'>$product_title</h5>

              <!-- Optional truncate if needed -->
              <p class='card-text' style='flex-grow: 1;'>$product_description</p>

              <p class='card-text'>Price: $product_price/-</p>

              <!-- Button group at the bottom -->
              <div class='mt-auto d-flex justify-content-between gap-2'>
                <a href='index.php?product_id=$product_id' class='btn bg-info flex-fill'>Add to cart</a>
                <a href='view_details.php?product_id=$product_id' class='btn btn-secondary flex-fill'>View more</a>
              </div>
            </div>
          </div>
        </div>
          
          
          ";
      }

    }
  }

}

// function for showing all products in display page
function display_all_products(){
    
  global $conn;

  if (!isset($_GET['categories'])) {
    if (!isset($_GET['brand'])) {
    


  $sel_query = "SELECT * FROM `products` order by rand()";
  $res_query = mysqli_query($conn,$sel_query);
  while($row =mysqli_fetch_assoc($res_query)){
      $product_id = $row['product_id'];
      $product_title = $row['product_title'];
      $product_description = $row['product_description'];
      $product_price = $row['product_price'];
      $product_image1 = $row['product_image1'];
      $category_id= $row['category_id'];
      $brand_id = $row['brand_id'];

      echo "

     
      
            <div class='col-md-4 mb-4'>
              <div class='card h-100'>
              <img src='admin_area/product_images/$product_image1' class='card-img-top' alt='...'>
            
            <!-- Make card-body a flex column container -->
            <div class='card-body d-flex flex-column'>
              <h5 class='card-title'>$product_title</h5>

              <!-- Optional truncate if needed -->
              <p class='card-text' style='flex-grow: 1;'>$product_description</p>

              <p class='card-text'>Price: $product_price/-</p>

              <!-- Button group at the bottom -->
              <div class='mt-auto d-flex justify-content-between gap-2'>
                <a href='index.php?product_id=$product_id' class='btn bg-info flex-fill'>Add to cart</a>
                <a href='view_details.php?product_id=$product_id' class='btn btn-secondary flex-fill'>View more</a>
              </div>
            </div>
          </div>
        </div>

      ";
  }

}
}
}






// for gettting unique category
function getting_unique_category(){

  // cards php code 
    // running query
    
    global $conn;

    if (isset($_GET['categories'])) {
    $category_id = $_GET['categories'];
      
  

    $sel_query = "SELECT * FROM `products` where category_id = $category_id";
    
    
    $res_query = mysqli_query($conn,$sel_query);
    $num_rows =mysqli_num_rows($res_query);
    if ($num_rows == 0) {
      echo "<h2 class = 'text-center text-danger'>No Category Records Found</h2>";
    }

    while($row =mysqli_fetch_assoc($res_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_price = $row['product_price'];
        $product_image1 = $row['product_image1'];
        $category_id= $row['category_id'];
        $brand_id = $row['brand_id'];

        echo "

              <div class='col-md-4 mb-4'>
              <div class='card h-100'>
              <img src='admin_area/product_images/$product_image1' class='card-img-top' alt='...'>
            
            <!-- Make card-body a flex column container -->
            <div class='card-body d-flex flex-column'>
              <h5 class='card-title'>$product_title</h5>

              <!-- Optional truncate if needed -->
              <p class='card-text' style='flex-grow: 1;'>$product_description</p>

              <p class='card-text'>Price: $product_price/-</p>

              <!-- Button group at the bottom -->
              <div class='mt-auto d-flex justify-content-between gap-2'>
                <a href='index.php?product_id=$product_id' class='btn bg-info flex-fill'>Add to cart</a>
                <a href='view_details.php?product_id=$product_id' class='btn btn-secondary flex-fill'>View more</a>
              </div>
            </div>
          </div>
        </div>
        
        
        ";
    }

  }
}


// for gettting unique brand
function getting_unique_brand(){

  // cards php code 
    // running query
    
    global $conn;

    if (isset($_GET['brand'])) {
    $brand_id = $_GET['brand'];
      
  

    $sel_query = "SELECT * FROM `products` where brand_id = $brand_id";
    $res_query = mysqli_query($conn,$sel_query);
    $num_rows =mysqli_num_rows($res_query);
    if ($num_rows == 0) {
      echo "<h2 class = 'text-center text-danger'>No Brands Records Found</h2>";
    }

    while($row =mysqli_fetch_assoc($res_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_price = $row['product_price'];
        $product_image1 = $row['product_image1'];
        $category_id= $row['category_id'];
        $brand_id = $row['brand_id'];

        echo "

      <div class='col-md-4 mb-4'>
              <div class='card h-100'>
              <img src='admin_area/product_images/$product_image1' class='card-img-top' alt='...'>
            
            <!-- Make card-body a flex column container -->
            <div class='card-body d-flex flex-column'>
              <h5 class='card-title'>$product_title</h5>

              <!-- Optional truncate if needed -->
              <p class='card-text' style='flex-grow: 1;'>$product_description</p>

              <p class='card-text'>Price: $product_price/-</p>

              <!-- Button group at the bottom -->
              <div class='mt-auto d-flex justify-content-between gap-2'>
                <a href='index.php?product_id=$product_id' class='btn bg-info flex-fill'>Add to cart</a>
                <a href='view_details.php?product_id=$product_id' class='btn btn-secondary flex-fill'>View more</a>
              </div>
            </div>
          </div>
        </div>
        
        
        ";
    }

  }
}



      function brandFunc(){

        global $conn;
             //  delivery brands
      $sel_brands = "SELECT * FROM brands";
      $runsql_brands = mysqli_query($conn, $sel_brands);
      // $row =mysqli_fetch_assoc($runsql_brands);
      while ($row =mysqli_fetch_assoc($runsql_brands)) {
        $brands_title = $row['brands_title'];
        $brands_id = $row['brand_id']; 

        echo "
          
    <li class='nav-item'>
      <a href='index.php?brand=$brands_id' class ='nav-link text-light'>$brands_title</a>
    </li>

        ";
      }
      }
  
   

      function categoryFunc(){

        global $conn;
             // categories
        
      $sel_category = "SELECT * FROM categories";
      $runsql_category =mysqli_query($conn,$sel_category);
      
      while($row_category = mysqli_fetch_assoc($runsql_category)) {
        $category_title =$row_category['category_title'];
        $category_id = $row_category['category_id'];

        echo "
        
        <li class ='nav-item'>
          <a href = 'index.php?categories=$category_id' class = 'nav-link text-light'>$category_title</a>
        </li>
        
        ";
      }
      }

        // searching products 
        function searchProduct(){

          // cards php code 
            // running query
            
            global $conn;
      
          if (isset($_GET['search_product_data'])) {
            $product_search = $_GET['search_product'];
          }
              
          
      
            $search_query = "SELECT * FROM `products` where product_keywords like '%$product_search%'";
            $ser_query = mysqli_query($conn,$search_query);
            $num_rows =mysqli_num_rows($ser_query);
            if ($num_rows == 0) {
              echo "<h2 class = 'text-center text-danger'>No Items Record found</h2>";
            }

            while($row =mysqli_fetch_assoc($ser_query)){
                $product_id = $row['product_id'];
                $product_title = $row['product_title'];
                $product_description = $row['product_description'];
                $product_price = $row['product_price'];
                $product_image1 = $row['product_image1'];
                $category_id= $row['category_id'];
                $brand_id = $row['brand_id'];
        
                echo "
        
                    <div class='col-md-4 mb-4'>
              <div class='card h-100'>
              <img src='admin_area/product_images/$product_image1' class='card-img-top' alt='...'>
            
            <!-- Make card-body a flex column container -->
            <div class='card-body d-flex flex-column'>
              <h5 class='card-title'>$product_title</h5>

              <!-- Optional truncate if needed -->
              <p class='card-text' style='flex-grow: 1;'>$product_description</p>

              <p class='card-text'>Price: $product_price/-</p>

              <!-- Button group at the bottom -->
              <div class='mt-auto d-flex justify-content-between gap-2'>
                <a href='index.php?product_id=$product_id' class='btn bg-info flex-fill'>Add to cart</a>
                <a href='view_details.php?product_id=$product_id' class='btn btn-secondary flex-fill'>View more</a>
              </div>
            </div>
          </div>
        </div>
                
                
                ";
            }
      
          }



          
function viewDetails(){

  // cards php code 
    // running query
    
    global $conn;
    if (isset($_GET['product_id'])) {

    if (!isset($_GET['categories'])) {
      if (!isset($_GET['brand'])) {
      
        $product_id = $_GET['product_id'];
  

    $sel_query = "SELECT * FROM `products` where product_id = $product_id";
    $res_query = mysqli_query($conn,$sel_query);
    while($row =mysqli_fetch_assoc($res_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_price = $row['product_price'];
        $product_image1 = $row['product_image1'];
        $product_image2 = $row['product_image2'];
        $product_image3 = $row['product_image3'];
        $category_id= $row['category_id'];
        $brand_id = $row['brand_id'];

        echo "

            <div class='col-md-4 mb-4'>
              <div class='card h-100'>
              <img src='admin_area/product_images/$product_image1' class='card-img-top' alt='...'>
            
            <!-- Make card-body a flex column container -->
            <div class='card-body d-flex flex-column'>
              <h5 class='card-title'>$product_title</h5>

              <!-- Optional truncate if needed -->
              <p class='card-text' style='flex-grow: 1;'>$product_description</p>

              <p class='card-text'>Price: $product_price/-</p>

              <!-- Button group at the bottom -->
              <div class='mt-auto d-flex justify-content-between gap-2'>
                <a href='index.php?product_id=$product_id' class='btn bg-info flex-fill'>Add to cart</a>
                <a href='index.php' class='btn btn-secondary flex-fill'>Back Home</a>
              </div>
            </div>
          </div>
        </div>
        
        
        <div class='col-md-8'>
            <!-- for details card -->
             <div class='row'>
                <div class='col-md-12'>
                   <h2 class = 'text-center text-info'>View Details</h2>
                </div>
                <div class='col-md-6'>
                <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>

                </div>
                <div class='col-md-6'>

                <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>

                </div>
             </div>
        </div>
        ";
    }

  }
}
}

}

    // getting ip address

function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        // IP from shared internet
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        // IP passed from a proxy
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        // Default IP from remote address
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

// Example usage
// echo "User's IP Address: " . getUserIP();


// function for cart

function cart(){

  if (isset($_GET['product_id'])) {
    global $conn;
    $get_id_address = getUserIP();

    $getid = $_GET['product_id'];


    $select_query = "SELECT * FROM `cart` WHERE ip_address = '$get_id_address' and product_id = '$getid'";
    $select_result =mysqli_query($conn,$select_query);
    $result = mysqli_num_rows($select_result);
    if ($result > 0) {
      echo "<script>alert('This cart already added')</script>";
      echo "<script>window.open('index.php', '_self')</script>";
     }
     else {
      $insert_query = "INSERT INTO `cart` (product_id,ip_address,quantity)values($getid,'$get_id_address',0)";
      $insert_result =mysqli_query($conn,$insert_query);
      echo "<script>alert('Cart has been addded')</script>";
      echo "<script>window.open('index.php', '_self')</script>";
    }
  
  } 

}

// function for cart counting

function cartCount(){
  if (isset($_GET['product_id'])) {
    global $conn;
    $get_id_address = getUserIP();
    $select_query = "SELECT * FROM `cart` WHERE ip_address = '$get_id_address'";
    $select_result =mysqli_query($conn,$select_query);
    $result = mysqli_num_rows($select_result);
  }else {
      global $conn;
      $get_id_address = getUserIP();
      $select_query = "SELECT * FROM `cart` WHERE ip_address = '$get_id_address'";
      $select_result =mysqli_query($conn,$select_query);
      $result = mysqli_num_rows($select_result);
    }
  echo $result;
} 


// cart total price function 

function cart_total_price(){
    global $conn;
    $total = 0;
    $get_id_address = getUserIP();
    $cart_query = "SELECT * FROM `cart` where ip_address = '$get_id_address' ";
    $cart_result = mysqli_query($conn,$cart_query);
    while ($row =mysqli_fetch_array($cart_result)){
      $product_id = $row['product_id'];
      $product_query = "SELECT * FROM `products` where product_id = $product_id";
      $product_result = mysqli_query($conn,$product_query);
      while ($row_product_price =mysqli_fetch_array($product_result)) {
          $product_price =array($row_product_price['product_price']);
          $product_value =array_sum($product_price);
          $total += $product_value;
      }
    }
    echo $total;
}



// get order details 
function get_order_details(){
  global $conn;
  $username =$_SESSION['username'];
  $get_username ="SELECT * FROM `user_table` where username = '$username'";
  $get_result =mysqli_query($conn,$get_username);
  while($row_result = mysqli_fetch_array($get_result)){
      $user_id =$row_result['user_id'];
      if (!isset($_GET['edit_account'])) {
        if (!isset($_GET['my_orders'])) {
          if (!isset($_GET['delete_account'])) {
              $get_user_id = "SELECT * FROM `user_orders` where user_id = $user_id and order_status = 'pending'";  
              $get_result_id = mysqli_query($conn,$get_user_id);
              $row_count =mysqli_num_rows($get_result_id);
              if ($row_count > 0){
        
                echo"
                  <h3 class ='text-center text-success mt-5'>You Have <span class = 'text-danger'> $row_count </span> Pending Orders. </h3>
                  <p class = 'text-center'><a href = 'profile.php?my_orders' >Order Details</a></p>                  
                ";
            } else{
              echo "
                  <h3 class ='text-center text-success mt-5'>You Have Zero Pending Orders. </h3>
                  <p class = 'text-center'><a href='../index.php' >Explore Order</a></p>                  
                ";
            }
          }
        }
      } 
    }
}

?>