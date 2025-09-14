<?php 

    if (isset($_GET['delete_payment'])) {
        $delete_payment =$_GET['delete_payment'];



        $delete_payment = "DELETE FROM `payment` where payment_id = $delete_payment";
        $query_run = mysqli_query($conn,$delete_payment);
        if ($query_run) {
            echo "<script>alert('Payment Deleted Successfully')</script>";
            echo "<script>window.open('./index.php?delete_payment')</script>";
        }
    }




?>