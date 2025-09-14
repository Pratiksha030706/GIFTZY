
<?php

    session_start(); // make sure it's at the top
    include('../includes/connection.php');
    include('../functions/common.php');
    
    if (isset($_GET['user_id'])) {
        $user_id =$_GET['user_id'];
    }


    // query for product id and total price 
    $ip_address_cart =  getUserIP();
    $product_total_price = 0;
    $cart_query_select = "SELECT* FROM  `cart` where ip_address ='$ip_address_cart' ";
    $result_cart =mysqli_query($conn,$cart_query_select);
    $invoice_no = mt_rand();
    $status = "pending";
    $row_cart =mysqli_num_rows($result_cart);
    while($result_row_cart =mysqli_fetch_array($result_cart)){
        $product_id =$result_row_cart['product_id'];
        // for product price 
        $product_query = "SELECT * FROM    `products` where product_id = $product_id";
        $result_product =mysqli_query($conn,$product_query);
        while($row_product =mysqli_fetch_array($result_product)){
            $product_price =array($row_product['product_price']);
            $product_value =array_sum($product_price);
            $product_total_price += $product_value;
            // echo $product_total_price;
        }
    }

    // for getting cart quantity 
     $get_cart="SELECT * FROM `cart`";
     $run_query =mysqli_query($conn,$get_cart);
     $get_item_quantity =mysqli_fetch_array($run_query);
     $quantity =$get_item_quantity['quantity'];
     if ($quantity == 0) {
        $quantity = 1;
        $subtotal = $product_total_price;
     }else{
        $quantity = $quantity;
        $subtotal = $product_total_price * $quantity;
     }

    //  insert data 

        $username = $_SESSION['username'];

        $get_user = "SELECT * FROM user_table WHERE username = '$username'";
        $run_user = mysqli_query($conn, $get_user);
        $row_user = mysqli_fetch_array($run_user);
        $user_id = $row_user['user_id'];

    $insert_query = "INSERT INTO `user_orders`(user_id,amount_due,invoice_no,total_products,order_date,order_status)
    VALUES($user_id,$subtotal,$invoice_no,$row_cart,NOW(),'$status')";
    $insert_result =mysqli_query($conn,$insert_query);
    if ($insert_result) {
        echo "<script>alert('Orders are inserted successfully')</script>";    
        echo "<script>window.open('profile.php','_self')</script>";    
    }


    // pending order data 
     $insert_query_pending = "INSERT INTO `order_pending`(user_id,invoice_no,product_id,quantity,order_status)
    VALUES($user_id,$invoice_no,$product_id,$quantity,'$status')";
    $insert_result_pending =mysqli_query($conn,$insert_query_pending);
    

    // deleting query carts 
    $delete_query = "DELETE FROM `cart` where ip_address = '$ip_address_cart'";
    $delete_result =mysqli_query($conn,$delete_query);



    ?>