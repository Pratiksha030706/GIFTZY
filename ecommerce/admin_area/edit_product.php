<?php 

    if (isset($_GET['edit_product'])) {
        $edit_product = intval($_GET['edit_product']);

        // fetching products 
        $get_product = "SELECT * FROM  `products` where product_id = $edit_product";
        $select_run =mysqli_query($conn,$get_product);
        $result =mysqli_fetch_assoc($select_run);

        $product_title =$result['product_title'];
        $product_description =$result['product_description'];
        $product_keywords =$result['product_keywords'];
        $category_id =$result['category_id'];
        $brand_id =$result['brand_id'];
        $product_image1 =$result['product_image1'];
        $product_image2 =$result['product_image2'];
        $product_image3 =$result['product_image3'];
        $product_price =$result['product_price'];

        // gettting category 
        $get_category = "SELECT * FROM  `categories` where category_id = $category_id";
        $category_run =mysqli_query($conn,$get_category);
        $result_category =mysqli_fetch_assoc($category_run);
        $category_title =$result_category['category_title'];
      

        // getting brands
        $get_brand = "SELECT * FROM  `brands` where brand_id = $brand_id";
        $get_run_brand =mysqli_query($conn,$get_brand);
        $result_brand =mysqli_fetch_assoc($get_run_brand);
        $brand_title =$result_brand['brands_title'];

    }



?>
<body>
    <h2 class = "text-center mt-3">Edit Product</h2>
    <form action="" method="post" enctype = "multipart/form-data">

        <div class="form-outline mb-4 w-50 m-auto">
            <label for="product_title" class = "form-label">Product Title</label>
            <input type="text" class = "form-control" value = "<?php echo $product_title; ?>" name = "product_title" required>
        </div>

        <div class="form-outline mb-4 w-50 m-auto">
            <label for="product_description" class = "form-label">Product Description</label>
            <input type="text" class = "form-control" value = "<?php echo $product_description; ?>" name = "product_description" required>
        </div>

        <div class="form-outline mb-4 w-50 m-auto">
            <label for="product_keywords" class = "form-label">Product Keywords</label>
            <input type="text" class = "form-control" value = "<?php echo $product_keywords; ?>" name = "product_keywords" required>
        </div>

        <div class="form-outline mb-4 w-50 m-auto">
            <label for="product_categories" class = "form-label">Product Categories</label>
         
            <select name="product_categories" class = "form-select">
                <option value="<?php echo $category_title?>"><?php echo $category_title?></option>
                <?php 
                
                $get_category_all = "SELECT * FROM `categories`";
                $run_all_category =mysqli_query($conn,$get_category_all);
                while ($row_category=mysqli_fetch_assoc($run_all_category)) {
                    $category_id=$row_category['category_id'];
                    $category_title=$row_category['category_title'];

                    echo "
                        <option value = '$category_id'>$category_title</option>
                    ";
                }
                
                
                ?>
                
            
            </select>
        </div>

        <div class="form-outline mb-4 w-50 m-auto">
            <label for="product_brands" class = "form-label">Product Brands</label>
            <select name="product_brands" class = "form-select">
                <option value="<?php echo $brand_title?>"><?php echo $brand_title?></option>
               
                   <?php 
                
                $get_brands_all = "SELECT * FROM `brands`";
                $run_all_brands =mysqli_query($conn,$get_brands_all);
                while ($row_brands=mysqli_fetch_assoc($run_all_brands)) {
                    $brands_id=$row_brands['brand_id'];
                    $brands_title=$row_brands['brands_title'];

                    echo "
                        <option value = '$brands_id'>$brands_title</option>
                    ";
                }
                
                
                ?>
            </select>
        </div>

        <div class="form-outline mb-4 w-50 m-auto">
            <label for="product_image1" class = "form-label">Product Image1</label>
            <div class="d-flex">
                <input type="file" class = "form-control w-90 m-auto"  name = "product_image1" required>
                <img src="./product_images/<?php echo $product_image1; ?>" alt="product img" class="img_setting">
            </div>
        </div>

         <div class="form-outline mb-4 w-50 m-auto">
            <label for="product_image2" class = "form-label">Product Image2</label>
            <div class="d-flex">
                <input type="file" class = "form-control w-90 m-auto"  name = "product_image2" required>
                <img src="./product_images/<?php echo $product_image2; ?>" alt="product img" class="img_setting">
            </div>
        </div>

         <div class="form-outline mb-4 w-50 m-auto">
            <label for="product_image3" class = "form-label">Product Image3</label>
            <div class="d-flex">
                <input type="file" class = "form-control w-90 m-auto" name = "product_image3" required>
                <img src="./product_images/<?php echo $product_image3; ?>" alt="product img" class="img_setting">
            </div>
        </div>

        <div class="form-outline mb-4 w-50 m-auto">
            <label for="product_price" class = "form-label">Product Price</label>
            <input type="text" class = "form-control" value = "<?php echo $product_price; ?>" name = "product_price" required>
        </div>
        
        <div class="w-50 m-auto">
            <input type="submit" name = "update_product" value = "Update Product" class = " btn mb-3 px-3 py-2 btn-info">
        </div>
    </form>
</body>


<?php 

    if (isset($_POST['update_product'])) {

        $product_title =$_POST['product_title'];
        $product_description =$_POST['product_description'];
        $product_keywords =$_POST['product_keywords'];
        $product_category =$_POST['product_categories'];
        $product_brand =$_POST['product_brands'];
        $product_price =$_POST['product_price'];

        $product_image1 =$_FILES['product_image1']['name'];
        $product_image2 =$_FILES['product_image2']['name'];
        $product_image3 =$_FILES['product_image3']['name'];

        $tmp_image1 =$_FILES['product_image1']['tmp_name'];
        $tmp_image2 =$_FILES['product_image2']['tmp_name'];
        $tmp_image3 =$_FILES['product_image3']['tmp_name'];

        // validation for fields not empty
        if ($product_title == '' or $product_description == '' or $product_keywords == '' or $product_category==''
        or $product_brand =='' or $product_image1 == '' or $product_image2 =='' or $product_image3 == '' or $product_price =='') {
            echo "<script>alert('Please fill all fields')</script>";
        } else{

            move_uploaded_file($tmp_image1 , "./product_images/$product_image1");
            move_uploaded_file($tmp_image2 , "./product_images/$product_image2");
            move_uploaded_file($tmp_image3 , "./product_images/$product_image3");
        }

        // update data into database
        $update_data = "update `products` set product_title ='$product_title', product_description = '$product_description',
        product_keywords = '$product_keywords', category_id = '$product_category' , brand_id = '$product_brand' , product_image1 = '$product_image1',
        product_image2 = '$product_image2', product_image3 = '$product_image3', product_price = '$product_price', date = NOW() where product_id = $edit_product";
        $update_query_run =mysqli_query($conn,$update_data);
        if ($update_query_run) {
            // echo "Data update successfully";
            echo "<script>window.open('./insert_products.php' , '_self')</script>";
        } 

    }





?>

