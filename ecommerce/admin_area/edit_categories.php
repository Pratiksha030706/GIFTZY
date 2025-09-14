<?php 

if (isset($_GET['edit_categories'])) {
    $edit_category_id = $_GET['edit_categories'];


    // fetch category 
    $select_category = "SELECT * FROM `categories` where category_id = $edit_category_id";
    $query_run = mysqli_query($conn,$select_category);
    $result_query = mysqli_fetch_assoc($query_run);
    $row = $result_query['category_title'];

    

}

if (isset($_POST['update_category'])) {
    $category_title = $_POST['edit_category'];


    // updating data 
    $update_category ="UPDATE `categories` set category_title = '$category_title' where category_id = $edit_category_id";
    $update_run = mysqli_query($conn,$update_category);
    if ($update_run) {
        echo "<script>alert('Category Update succesfully')</script>";
        echo "<script>window.open('./index.php?view_categories', '_self')</script>";
    }
}




?>




<div class="container mt-3">
    <h3 class = "text-center text-success">Edit categories</h3>
    <form action="" method="post" class = "text-center">
    
      <div class="form-outline mb-4 w-50 m-auto">
        <label for="edit_category" class = "form-label">Edit Category</label>
        <input type="text" class = "form-control" name = "edit_category" id = "edit_category" value = "<?php echo $row; ?>" required >
      </div>

      <input type="submit" name = "update_category" value = "Update Category" class = "btn bg-info mb-5">
        
    </form>
</div>