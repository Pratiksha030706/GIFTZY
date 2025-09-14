<h3 class = "text-center text-success mt-3">All Payments</h3>
<table class="table table-bordered mt-5 text-center">
    <thead class = "bg-info">

    <?php 
    
    $get_payments = "SELECT * FROM `payment`";
    $query_payment_run =mysqli_query($conn, $get_payments);
    $row_count = mysqli_num_rows($query_payment_run);
    if ($row_count == 0 ) {
        echo "<h2  class = 'text-center bg-danger'>No Payments Yet</h2>";
    }else{
        echo "
        
        
            <tr>
                <th>Sl No</th>
                <th>Payment Id</th>
                <th>Invoice No</th>
                <th>Amount</th>
                <th>Payment Mode</th>
                <th>Order Date</th>
                <th>Delete</th>
            
            </tr>
        </thead>
        <tbody class = 'bg-secondary text-light'>
        
        
        ";
        $number = 0;
        while ($row_count_result = mysqli_fetch_assoc($query_payment_run)) {
                    $order_id =$row_count_result['order_id'];
                    $payment_id =$row_count_result['payment_id'];
                    $invoice_no = $row_count_result['invoice_no'];
                    $amount = $row_count_result['amount'];
                    $payment_method = $row_count_result['payment_method'];
                    $date = $row_count_result['date'];
                    $number++;

                    echo "
                     <tr>
                        <td>$number</td>
                        <td>$payment_id</td>
                        <td>$invoice_no</td>
                        <td>$amount</td>
                        <td>$payment_method</td>
                        <td>$date</td>
                        <td><a href='index.php?delete_payment=$payment_id'><i class = 'text-light fa-solid fa-trash'></i></a></td>

                    </tr>
                    
                    ";
        }
    }
    
    
    ?>


      
    </tbody>
</table>