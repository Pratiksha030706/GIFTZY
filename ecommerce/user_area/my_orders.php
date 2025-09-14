

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <!-- for getting userid -->
    <?php
    
    $username =$_SESSION['username'];
    $get_user_query = "SELECT * FROM `user_table` where username = '$username'";
    $query_execute =mysqli_query($conn,$get_user_query);
    $row_fetch =mysqli_fetch_assoc($query_execute);
    $user_id =$row_fetch['user_id'];
   

    
    ?>
    <h3 class ="text-success">My Orders Page</h3>
    <table class="table table-bordered">
        <thead class="bg-info">
            <tr>
                <th>SI no</th>
                <th>Amount due</th>
                <th>Total Products</th>
                <th>Invoice No</th>
                <th>Date</th>
                <th>Complete/Incomplete</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody class="bg-secondary text-light">
            <!-- for getting order details -->
             <?php
             
            $get_order_details = "SELECT * FROM `user_orders` where user_id = $user_id";
            $query_execute_orders =mysqli_query($conn,$get_order_details);
            $number =1;
            while($row_counting = mysqli_fetch_assoc($query_execute_orders)){
                $order_id =$row_counting['order_id'];
                $amount_due =$row_counting['amount_due'];
                $invoice_no =$row_counting['invoice_no'];
                $total_products =$row_counting['total_products'];
                $order_date =$row_counting['order_date'];
                $order_status =$row_counting['order_status'];
                // echo $order_date;
                // die();
                if ($order_status == 'pending') {
                    $order_status = "Incomplete";
                }else{
                    $order_status = "Complete";
                }

                echo "
                 <tr>
                <td>$number</td>
                <td>$amount_due</td>
                <td>$total_products</td>
                <td>$invoice_no</td>
                <td>$order_date</td>
                <td>$order_status</td>";
                ?>

                <?php

                if($order_status == "Complete"){
                     echo "<td>Paid</td>";
                }else{
                     echo "<td><a href='confirm_payment.php?user_id=$user_id' class='text-light'>Confirm</a></td>
                    </tr>";
                
                }

              
                $number++;
            }
             
             
             
             
             ?>
         
        </tbody>
    </table>
</body>
</html>