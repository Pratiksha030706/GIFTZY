<h3 class = "text-center text-success">All Brands</h3>
<table class="table table-bordered">
    <thead  class ="bg-info text-center">
        <tr>
            <th>SI No</th>
            <th>Brands Title</th>
            <th>Edit </th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody class = "bg-secondary text-light text-center">
        <tr>
            <?php 

                $select_brand = "SELECT * FROM `brands`";
                $select_brand_run =mysqli_query($conn,$select_brand);
                $number = 0;
                while($row_brand = mysqli_fetch_assoc($select_brand_run)){
                    $brand_id =$row_brand['brand_id'];
                    $brand_title =$row_brand['brands_title'];
                    $number++;
            ?>
            <td><?php echo $number; ?></td>
            <td><?php echo $brand_title; ?></td>
            <td><a href="index.php?edit_brand=<?php echo $brand_id; ?>"><i class = "text-light fa-solid fa-pen-to-square"></i></a></td>
            <td><a href="index.php?delete_brands=<?php echo $brand_id; ?>"><i class = "text-light fa-solid fa-trash"></i></a></td>
            
        </tr>
        <?php 
                }?>
    </tbody>
</table>