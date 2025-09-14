<h3 class = "text-center text-success mt-3">List of Users</h3>
<table class="table table-bordered mt-5 text-center">
    <thead class = "bg-info">

        <?php 
            $get_users ="SELECT * FROM `user_table`";        
            $run_query =mysqli_query($conn,$get_users);    
            $row_count=mysqli_num_rows($run_query);

            if ($row_count == 0) {
                echo "<h2 class = 'text-center bg-danger mt-5'>Not User Register Yet</h2>";
            }else{
                echo "

                <tr>
                    <th>Sl No</th>
                    <th>Username</th>
                    <th>User Email</th>
                    <th>User Image</th>
                    <th>User Address</th>
                    <th>User Mobile</th>
                    <th>Delete</th>
                </tr>
                </thead>
                <tbody class = 'bg-secondary text-white '>
              
                ";
                $number = 0;
                while ($row_count_result=mysqli_fetch_assoc($run_query)) {
                    $user_id =$row_count_result['user_id'];
                    $username =$row_count_result['username'];
                    $user_email =$row_count_result['user_email'];
                    $user_image =$row_count_result['user_image'];
                    $user_address =$row_count_result['user_address'];
                    $user_mobile =$row_count_result['user_mobile'];
                    $number++;
                    echo "
                            <tr>
                                <td>$number</td>
                                <td>$username</td>
                                <td>$user_email</td>
                                <td><img src = '../user_area/user_images/$user_image' alt = '$username' class = 'img_setting'/></td>
                                <td>$user_address</td>
                                <td>$user_mobile</td>
                                <td><a href='index.php?delete_user=$user_id' class = 'text-light'><i class = 'fa-solid fa-trash'></i></a></td>
                            </tr>

                    ";
                }
            }
        ?>

    
    
    </tbody>
</table>