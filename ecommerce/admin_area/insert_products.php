<?php

  include('../includes/connection.php');

  if (isset($_POST['insert_button'])) {
    $product_title = $_POST['product_title'];
    $product_description = $_POST['product_description'];
    $product_keywords = $_POST['product_keywords'];
    $product_category = $_POST['product_category'];
    $product_brand = $_POST['product_brand'];
    $product_price = $_POST['product_price'];
    $product_status = "true";
    // accessing images
    $product_image1 = $_FILES['product_image1']['name'];
    $product_image2 = $_FILES['product_image2']['name'];
    $product_image3 = $_FILES['product_image3']['name'];

  

    // accessing tmp path

    $tmp_image1 = $_FILES['product_image1']['tmp_name'];
    $tmp_image2 = $_FILES['product_image2']['tmp_name'];
    $tmp_image3 = $_FILES['product_image3']['tmp_name'];


    
   

    //form validations for empty

    if ($product_title == '' || $product_description == '' || $product_keywords == ''
    || $product_category == '' ||  $product_brand == '' ||  $product_image1 == ''
    || $product_image2 == '' || $product_image3 == '' ||  $product_price == '') {

    echo "<script>alert('Please fill all fields are required')</script>";

} else {
    // Upload images
    move_uploaded_file($tmp_image1, "./product_images/$product_image1");
    move_uploaded_file($tmp_image2, "./product_images/$product_image2");
    move_uploaded_file($tmp_image3, "./product_images/$product_image3");

    //  Now insert product
    $sql_query = "INSERT INTO `products`(product_title, product_description, product_keywords, category_id,
        brand_id, product_image1, product_image2, product_image3, product_price, date, status) VALUES (
        '$product_title','$product_description','$product_keywords','$product_category','$product_brand',
        '$product_image1','$product_image2','$product_image3','$product_price',NOW(),'$product_status')";
        
    $sql_result = mysqli_query($conn, $sql_query);

    if($sql_result) {
       
      echo "
      <script>
            alert('Successfully inserted the product');
            window.location.href = 'index.php';
      </script>";
        exit();

    }
}

    
    // if ($product_title == '' || $product_description == '' || $product_keywords == ''
    //     || $product_category == '' ||  $product_brand == '' ||  $product_image1 == ''
    //     || $product_image2 == '' || $product_image3 == '' ||  $product_price == '') {
      
    //     echo "<script>alert('Please  fill all fields are required')</script>";
              
      
    // }else{


    //         move_uploaded_file($tmp_image1, "./product_images/$product_image1");
    //         move_uploaded_file($tmp_image2, "./product_images/$product_image2");
    //         move_uploaded_file($tmp_image3, "./product_images/$product_image3");
        
    //          // query for insert data
    //         $sql_query = "INSERT INTO `products`(product_title,product_description,product_keywords,category_id,
    //         brand_id,product_image1,product_image2,product_image3,product_price,date,status)VALUES
    //         ('$product_title','$product_description','$product_keywords','$product_category','$product_brand',
    //         '$product_image1','$product_image2','$product_image3','$product_price',NOW(),'$product_status')";
    //         $sql_result = mysqli_query($conn,$sql_query);

    //         if($sql_result) {
    //         echo "<script>alert('Successfully inserted the products')</script>";
    //       }
    // }
      

  }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Products Admin dashboard</title>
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

   

</head>
<body class ="bg-light">
    <div class="container mt-3">
      <h2 class = "text-center">Insert Products</h2>
      <!-- form -->
       <form action="" method="post" enctype = "multipart/form-data">
        <div class="form-outline mb-3 w-50 m-auto">
          <label for = "product_title" class="form-lable">Product Title</label>
          <input type="text" class="form-control" placeholder = "Enter product title..." name = "product_title">
        </div>

        <div class="form-outline mb-3 w-50 m-auto">
          <label for = "product_description" class="form-lable">Product Description</label>
          <input type="text" class="form-control" placeholder = "Enter product description..." name = "product_description">
        </div>

        <div class="form-outline mb-3 w-50 m-auto">
          <label for = "product_keywords" class="form-lable">Product Keywords</label>
          <input type="text" class="form-control" placeholder = "Enter product keywords..." name = "product_keywords">
        </div>

        <div class="form-outline mb-3 w-50 m-auto">
          
          <select name="product_category" id="" class = "form-select" required>
            <option value="">Select a category</option>


            <?php

              $category_query = "SELECT * FROM categories";
              $sql_res = mysqli_query($conn,$category_query);
              while ( $sql_row = mysqli_fetch_assoc($sql_res)) {
                  $categories_title = $sql_row['category_title'];
                  $categories_id = $sql_row['category_id'];

                  echo "
                     <option value='$categories_id'>$categories_title</option>
                  ";
              }
             
              
            
            ?>
            <!-- <option value="">Category1</option>
            <option value="">Category1</option>
            <option value="">Category1</option>
            <option value="">Category1</option> -->
          </select>

        </div>

        
        <div class="form-outline mb-3 w-50 m-auto">
          
          <select name="product_brand" id="" class = "form-select" required>
            <option value="">Select a brand</option>
         <?php
          
          $product_query = "SELECT * FROM brands";
          $product_res = mysqli_query($conn,$product_query);
          while ($product_row = mysqli_fetch_assoc($product_res)) {
            $brand_title = $product_row['brands_title'];
            $brand_id = $product_row['brand_id'];

            echo "
            
            <option value ='$brand_id'>$brand_title</option>
            
            
            ";
          }
         
         
         ?>
          </select>

        </div>

        <div class="form-outline mb-3 w-50 m-auto">
          <label for = "product_image1" class="form-lable">Product Image1</label>
          <input type="file" class="form-control"  name = "product_image1">
        </div>

        <div class="form-outline mb-3 w-50 m-auto">
          <label for = "product_image2" class="form-lable">Product Image2</label>
          <input type="file" class="form-control"  name = "product_image2">
        </div>

        <div class="form-outline mb-3 w-50 m-auto">
          <label for = "product_image3" class="form-lable">Product Image3</label>
          <input type="file" class="form-control"  name = "product_image3">
        </div>

        <div class="form-outline mb-3 w-50 m-auto">
          <label for = "product_price" class="form-lable">Product Price</label>
          <input type="text" class="form-control" placeholder = "Enter product price..." name = "product_price">
        </div>
      

        <div class="form-ouline mb-4 w-50 m-auto">
          <input type="submit" class ="btn btn-primary" value = "Insert Button" name ="insert_button"> 
        </div>
       </form>
    </div>
</body>
</html>