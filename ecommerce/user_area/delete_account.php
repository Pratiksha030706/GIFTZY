
    <h3 class="text-danger mb-5">Delete Account</h3>
    <form action="" method="post">
        <div class="form-outline mb-4">
            <input type="submit" value = "delete account" class = "form-control w-50 m-auto" name ="delete">
        </div>
         <div class="form-outline mb-4">
            <input type="submit" value = " don't delete account" class = "form-control w-50 m-auto" name ="dont_delete">
        </div>
    </form>

    <?php 

        if (isset($_POST['delete'])) {
            $username_session = $_SESSION['username'];

            // delete query 
            $delete_query = "DELETE FROM `user_table` where username = '$username_session'";
            $query_run = mysqli_query($conn,$delete_query);
            if ($query_run) {
                echo "<script>alert('Account Deleted Successfully')</script>";
                echo "<script>window.open('../index.php','_self')</script>";
            }
        }

        if (isset($_POST['dont_delete'])) {

            echo "<script>window.open('profile.php', '_self')</script>";

        }
    
    
    
    ?>