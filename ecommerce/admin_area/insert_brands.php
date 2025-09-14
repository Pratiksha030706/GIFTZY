<?php

    include('../includes/connection.php');
    if (isset($_POST['insert_brand'])) {
        $brand_title = $_POST['brand_title'];


        $select_brand = "SELECT * FROM brands WHERE brands_title = '$brand_title' ";
        $result_select =mysqli_query($conn,$select_brand);
        $numbers =  mysqli_num_rows($result_select);
        if ($numbers>0) {
        
            echo "<script>alert(' Repeated Brand Data Not Submitting ')</script>";
        } else{

            $brand_insert = "INSERT INTO brands(brands_title)VALUES('$brand_title')";
            $brand_result = mysqli_query($conn,$brand_insert);
            if ($brand_insert) {
                echo "<script>alert('Brand submmited successfully')</script>";
            }
        }

       
    }
?>



<form action="" method="post" class = "mt-4">

<div class="input-group mb-3">
  <span class="input-group-text bg-info"><i class="fa-solid fa-receipt"></i></span>
  <input type="text" class="form-control" placeholder="Insert brands"  name = "brand_title" aria-label="Insert brands" >
</div>
<div class="input-group mb-3">
<input type="submit" value="Insert Brand" name = "insert_brand" class = "bg-info py-2 border-0 my-2">
  <!-- <button class = "bg-info py-2 border-0">Insert Brands</button> -->
</div>
 

</form>