<?php 

if (isset($_GET['delete_user'])) {
    $delete_user = $_GET['delete_user'];

    // delete query 
    $delete_query = "DELETE FROM `user_table` where user_id = $delete_user";
    $delete_run = mysqli_query($conn,$delete_query);
    if ($delete_run) {

    echo "<script>alert('User deleted successfully')</script>";

    echo "<script>window.open('./index.php?list_users' , '_self')</script>";

    }
}




?>