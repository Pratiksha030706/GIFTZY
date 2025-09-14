<?php 

if (isset($_GET['delete_order'])) {
    $delete_order =$_GET['delete_order'];

    $delete_query_order ="DELETE from `user_orders` where order_id =$delete_order";
    $delete_query_run =mysqli_query($conn,$delete_query_order);
    if ($delete_query_run) {
        echo "<script>alert('Order Deleted Successfully')</script>";    
        echo "<script>window.open('index.php?list_orders' , '_self')</script>";    
    }
}




?>