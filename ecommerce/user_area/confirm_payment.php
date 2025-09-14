<?php
    include('../includes/connection.php');
    session_start();


    if (isset($_GET['user_id'])) {
        $user_id =$_GET['user_id'];
    }

    $select_query = "SELECT * FROM `user_orders` where user_id = $user_id ";
    $select_execute =mysqli_query($conn,$select_query);
    $row_fetch =mysqli_fetch_assoc($select_execute);
    $invoice_no = $row_fetch['invoice_no'];
    $amount_due = $row_fetch['amount_due'];
    // $payment_due = $row_fetch['payment_'];


    // if button is click confirm 
    if (isset($_POST['payment_button'])) {
        $invoice_no =$_POST['invoice_no'];
        $amount_due =$_POST['amount_due'];
        $payment_method =$_POST['payment_method'];

        // insert data
        $insert_query = "INSERT into `payment`(order_id,invoice_no,amount,payment_method) 
        values($user_id,$invoice_no,$amount_due,'$payment_method')";
        $insert_run =mysqli_query($conn,$insert_query);
        if ($insert_run) {
            echo "<script>window.open('profile.php?my_orders', '_self')</script>";
        }


        // update data 
        $update_query = "UPDATE `user_orders` set order_status = 'complete' where user_id = $user_id";
        $update_run =mysqli_query($conn,$update_query);
       


    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Payment</title>
      <!-- bootsrap link -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
      crossorigin="anonymous">
</head>
<body class = "bg-secondary">
    <div class="container my-5">
        <h2 class = "text-center text-light mb-3">Confirm Payment</h2>
        <form action="" method="post">

            <div class="form-outline mb-3 w-50 m-auto text-center">
                <input type="text" name ="invoice_no" class="form-control w-50 m-auto" value = "<?php echo $invoice_no; ?>">
            </div>

            <div class="form-outline mb-3 w-50 m-auto text-center">
                <label for="payment" class="text-light">Amount</label>
                <input type="text" name ="amount_due" class="form-control w-50 m-auto" value = "<?php echo $amount_due; ?>">
            </div>

            <div class="form-outline mb-3 w-50 m-auto text-center">
                <select name="payment_method" class = "form-select w-50 m-auto">
                    <option >Select a payment method</option>
                    <option >Jazzcash</option>
                    <option >Easypaisa</option>
                    <option >Bank</option>
                    <!-- <option value=""></option> -->
                </select>
            </div>

            
            <div class="form-outline mb-3 w-50 m-auto text-center">
                <input type="submit" value = "Confirm" class ="bg-info py-2 px-3 border-0" name ="payment_button">
            </div>
        </form>
    </div>
</body>
</html>