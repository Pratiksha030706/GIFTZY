<?php 

if (isset($_GET['edit_brand'])) {
    $edit_brand_id = $_GET['edit_brand'];


    // fetch brand 
    $select_brand = "SELECT * FROM `brands` where brand_id = $edit_brand_id";
    $query_run_brand = mysqli_query($conn,$select_brand);
    $result_query_brand = mysqli_fetch_assoc($query_run_brand);
    $row_brand = $result_query_brand['brands_title'];

    

}

if (isset($_POST['update_brand'])) {
    $brand_title = $_POST['edit_brand'];


    // updating data 
    $update_brand ="UPDATE `brands` set brands_title = '$brand_title' where brand_id = $edit_brand_id";
    $update_run_brand = mysqli_query($conn,$update_brand);
    if ($update_run_brand) {
        echo "<script>alert('brand Update succesfully')</script>";
        echo "<script>window.open('./index.php?view_brand', '_self')</script>";
    }
}




?>




<div class="container mt-3">
    <h3 class = "text-center text-success">Edit Brands</h3>
    <form action="" method="post" class = "text-center">
    
      <div class="form-outline mb-4 w-50 m-auto">
        <label for="edit_brand" class = "form-label">Edit brand</label>
        <input type="text" class = "form-control" name = "edit_brand" id = "edit_brand" value = "<?php echo $row_brand; ?>" required >
      </div>

      <input type="submit" name = "update_brand" value = "Update brand" class = "btn bg-info mb-5">
        
    </form>
</div>