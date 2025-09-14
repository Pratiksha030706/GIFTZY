
<body>
    <h3 class="text-center text-success my-3">View Products</h3>
    <table class="table table-bordered text-center">
        <thead class = "bg-info">
            <tr>
                <th>Product ID</th>
                <th>Product title</th>
                <th>Product Image</th>
                <th>Product Pirce</th>
                <th>Total Sold</th>
                <th>Status</th>
                <th>Edit</th>
                <th>Delelte</th>
            </tr>
        </thead>
        <tbody class = "bg-secondary text-light">
            <?php 
            $get_products ="SELECT * FROM  `products`";
            $query_run = mysqli_query($conn,$get_products);
            $number=0;
            while ($row_result = mysqli_fetch_assoc($query_run)) {
                $product_id =$row_result['product_id'];
                $product_title =$row_result['product_title'];
                $product_image1 =$row_result['product_image1'];
                $product_price =$row_result['product_price'];
                $status =$row_result['status'];
                $number++;
                ?>
                
                <tr>
                <td><?php echo $number; ?></td>
                <td><?php echo $product_title; ?></td>
                <td><img src = './product_images/<?php echo $product_image1; ?>' class='img_setting'/></td>
                <td><?php echo $product_price; ?></td>
                <td>
                    <?php 
                        $select_sell="SELECT * FROM `order_pending` where product_id = $product_id";
                        $query_sell = mysqli_query($conn,$select_sell);
                        $row_count = mysqli_num_rows($query_sell);
                        echo $row_count;
                    
                    
                    ?>
                </td>
                <td><?php echo $status; ?></td>
                <td><a href='index.php?edit_product=<?php echo $product_id; ?>' class = 'text-light'><i class='fa-solid fa-pen-to-square'></i></a></td>
                <td><a href='index.php?delete_product=<?php echo $product_id; ?>' class = 'text-light'><i class='fa-solid fa-trash'></i></a></td>
            </tr>
                <?php
            }
            
            ?>
         
        </tbody>
    </table>

