<h3 class = "text-center text-success">All categories</h3>
<table class="table table-bordered">
    <thead  class ="bg-info text-center">
        <tr>
            <th>SI No</th>
            <th>Category Title</th>
            <th>Edit </th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody class = "bg-secondary text-light text-center">
        <tr>
            <?php 

                $select_categories = "SELECT * FROM `categories`";
                $select_run =mysqli_query($conn,$select_categories);
                $number = 0;
                while($row = mysqli_fetch_assoc($select_run)){
                    $category_id =$row['category_id'];
                    $category_title =$row['category_title'];
                    $number++;
            ?>
            <td><?php echo $number; ?></td>
            <td><?php echo $category_title; ?></td>
            <td><a href="index.php?edit_categories=<?php echo $category_id; ?>"><i class = "text-light fa-solid fa-pen-to-square"></i></a></td>
            <td><a href="index.php?delete_categories=<?php echo $category_id; ?>"><i class = "text-light fa-solid fa-trash"></i></a></td>
            
        </tr>
        <?php 
                }?>
    </tbody>
</table>