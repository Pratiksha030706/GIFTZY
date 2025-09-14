<?php

    include('../includes/connection.php');

    if (isset($_POST['insert_cat'])){
        $category_title = $_POST['cat_title'];

       

        $select_query = "SELECT * FROM categories WHERE category_title = '$category_title'";
        $result_select = mysqli_query($conn,$select_query);
        $numbers = mysqli_num_rows($result_select); 
        if ($numbers>0) {
            echo "<script>alert(' Repeated Data Not Submitting ')</script>";
        }
        else{

            $insert_query = "INSERT into categories(category_title) VALUES('$category_title')";
            $result = mysqli_query($conn,$insert_query);
            if ($result) {
                echo "<script>alert('Data submmited successfully')</script>"; 
            }
        }
    }


?>


<form action="" method="post" class = "mt-4">

<div class="input-group mb-3">
  <span class="input-group-text bg-info"><i class="fa-solid fa-receipt"></i></span>
  <input type="text" class="form-control" placeholder="insert categories" name = "cat_title" aria-label="insert categories" aria-describedby="basic-addon1">
</div>
<div class="input-group mb-3">
  <input type="submit" value="Insert Categories" name = "insert_cat" class = "bg-info py-2 border-0 my-2">
  <!-- <button class = "bg-info py-2 border-0" name>Insert Categories</button> -->
</div>


</form>