<?php 

    if (isset($_GET['delete_categories'])) {
        $delete_id = $_GET['delete_categories'];


        $delete_categories_query = "DELETE from `categories` where category_id = $delete_id";
        $category_query_run =mysqli_query($conn,$delete_categories_query);
        if ($category_query_run) {
            echo "<script>alert('Category Deleted Successfully')</script>";
            echo "<script>window.open('./index.php?view_categories' , '_self')</script>";
        }
    }




?>