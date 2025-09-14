<?php 

    if (isset($_GET['edit_account'])) {
        $user_session_name = $_SESSION['username'];
        // fetching data
        $select_query = "SELECT * FROM `user_table` where username = '$user_session_name'";
        $select_result = mysqli_query($conn,$select_query);
        $row_fetch =mysqli_fetch_assoc($select_result);

        $user_id =$row_fetch['user_id'];
        $username =$row_fetch['username'];
        $user_email =$row_fetch['user_email'];
        $user_address =$row_fetch['user_address'];
        $user_mobile =$row_fetch['user_mobile'];
        
    }

    // updating data 

    if (isset($_POST['user_update'])) {
        $user_session_name = $_SESSION['username'];
        // fetching data
        $select_query = "SELECT * FROM `user_table` where username = '$user_session_name'";
        $select_result = mysqli_query($conn,$select_query);
        $row_fetch =mysqli_fetch_assoc($select_result);

        $user_id =$row_fetch['user_id'];

        // $udpate_id = $user_id;
        // $user_id =$_POST['user_id'];
        $username =$_POST['username'];
        $user_email =$_POST['user_email'];
        $user_address =$_POST['user_address'];
        $user_mobile =$_POST['user_mobile'];
        $user_image =$_FILES['user_image']['name'];
        $user_image_tmp =$_FILES['user_image']['tmp_name'];

        // for moving pictures to the desired path 
        move_uploaded_file($user_image_tmp,"./user_images/$user_image");

        // for udpating data query
        $update_query = "UPDATE `user_table` set username = '$username' , user_email = '$user_email',
        user_image = '$user_image', user_address ='$user_address', user_mobile = '$user_mobile' where user_id = '$user_id'";
        $update_result =mysqli_query($conn,$update_query);
        if ($update_result) {
            
            echo "<script>window.location.href = 'logout.php';</script>";
        }

    }




?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2 class = "text-center text-success my-4">Edit Account</h2>
    <form action="" method = "post" enctype = "multipart/form-data">
        <div class="form-ouline mb-4">
            <input type="text" class = "form-control w-50 m-auto"  value = "<?php echo $username; ?>" name="username">
        </div>
        <div class="form-ouline mb-4">
            <input type="email" class = "form-control w-50 m-auto" value = "<?php echo $user_email; ?>" name="user_email">
        </div>
        <div class="form-ouline mb-4 d-flex w-50 m-auto">
            <input type="file" class = "form-control m-auto" name="user_image">
            <img src="./user_images/<?php echo $row_result ?>" alt="user pic" class = "user_pic">
        </div>
        <div class="form-ouline mb-4">
            <input type="text" class = "form-control w-50 m-auto" value = "<?php echo $user_address; ?>" name="user_address">
        </div>
        <div class="form-ouline mb-4">
            <input type="number" class = "form-control w-50 m-auto" value = "<?php echo $user_mobile; ?>" name="user_mobile">
        </div>

        <input type="submit" class = "bg-info py-1 px-3" value ="Update" name="user_update">

    </form>
</body>
</html>