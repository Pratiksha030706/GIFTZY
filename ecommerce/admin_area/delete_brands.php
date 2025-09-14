<?php 

    if (isset($_GET['delete_brands'])) {
        $delete_id_brands = $_GET['delete_brands'];


        $delete_brands_query = "DELETE from `brands` where brand_id = $delete_id_brands";
        $brands_query_run =mysqli_query($conn,$delete_brands_query);
        if ($brands_query_run) {
            echo "<script>alert('Brand Deleted Successfully')</script>";
            echo "<script>window.open('./index.php?view_brand' , '_self')</script>";
        }
    }




?>