<h3 class = "text-center text-success mt-3">List of Orders</h3>
<table class="table table-bordered mt-5 text-center">
    <thead class = "bg-info">

        <?php 
        
        $get_orders = "SELECT * FROM `user_orders`";
        $query_run =mysqli_query($conn,$get_orders);
        $row_count =mysqli_num_rows($query_run);
      

            if ($row_count ==0) {
                echo "<h2 class = 'bg-danger text-center'>No orders yet</h2>";
            }else{
                  echo "        
                <tr>
                    <th>Sl No</th>
                    <th>Due Amount</th>
                    <th>Invoice No</th>
                    <th>Total Products</th>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody class = 'bg-secondary text-light'>";
                $number = 0;
                while ($row_result = mysqli_fetch_assoc($query_run)) {
                    $order_id =$row_result['order_id'];
                    $user_id =$row_result['user_id'];
                    $amount_due = $row_result['amount_due'];
                    $invoice_no = $row_result['invoice_no'];
                    $total_products = $row_result['total_products'];
                    $order_date = $row_result['order_date'];
                    $order_status = $row_result['order_status'];
                    $number++;
                }
                echo "
                    <tr>
                        <td>$number</td>
                        <td>$amount_due</td>
                        <td>$invoice_no</td>
                        <td>$total_products</td>
                        <td>$order_date</td>
                        <td>$order_status</td>
                        <td><a href='index.php?delete_order=$order_id'><i class = 'text-light fa-solid fa-trash'></i></a></td>

                    </tr>
                ";
            }
        
        ?>


    
    </tbody>
</table>