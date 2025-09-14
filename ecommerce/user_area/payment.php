
<?php

    include('../includes/connection.php');
    include('../functions/common.php');
    // session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
      <!-- bootsrap link -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
      crossorigin="anonymous"
    />
    <style>
        img{
            width: 90%;
            margin:auto;
            display:block;
        }
    </style>
</head>
<body>
    <!-- for selecting user id  -->
     <?php
     
     $ip_address = getUserIP();
     $select_query = "SELECT * FROM `user_table` where user_ip = '$ip_address'";
     $run_query =mysqli_query($conn,$select_query);
     $result_query=mysqli_fetch_array($run_query);
     $user_id = $result_query['user_id'];
     
     ?>
    <div class="container">
        <h2 class ="text-center text-info">Payment Page</h2>
        <div class="row d-flex justify-content-center align-items-center mt-5">
            <div class="col-md-6">
                <a href=""><img src="../images/payment.jfif" alt="payment pic"></a>
            </div>
             <div class="col-md-6">
                <a href="order.php?user_id=<?php echo $user_id; ?>"class="text-center"><h3>Payment offline</h3></a>
            </div>
        </div>
    </div>
</body>
</html>