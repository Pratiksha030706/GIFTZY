<?php 

if (isset($_GET['delete_product'])) {
    $delete_id = $_GET['delete_product'];

    // delete query 
    $delete_query = "DELETE FROM `products` where product_id = $delete_id";
    $delete_run = mysqli_query($conn,$delete_query);
    if ($delete_run) {

    echo "<script>alert('Product deleted successfully')</script>";

    echo "<script>window.open('./index.php' , '_self')</script>";

    }
}




?>