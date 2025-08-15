 <?php
session_start();
include('config.php');

if (isset($_SESSION['UserID'])) {
    $user_id = $_SESSION['UserID'];
} else {
    header("Location: login.php");
    exit();
}


if (isset($_POST['UpdateProfile'])) {
    
    $update_name = filter_input(INPUT_POST, 'update_name', FILTER_SANITIZE_STRING);
    $update_surname = filter_input(INPUT_POST, 'update_surname', FILTER_SANITIZE_STRING);
    $update_email = filter_input(INPUT_POST, 'update_email', FILTER_VALIDATE_EMAIL);
    
   
    if ($update_name && $update_email) {
    
        $query = $connection->prepare("UPDATE `users` SET Name = :name, Email = :email, Surname = :surname WHERE id = :id");
        $query->bindParam(":name", $update_name, PDO::PARAM_STR);
        $query->bindParam(":surname", $update_surname, PDO::PARAM_STR);
        $query->bindParam(":email", $update_email, PDO::PARAM_STR);
        $query->bindParam(":id", $user_id, PDO::PARAM_INT);
        $query->execute();


        $_SESSION['Name'] = $update_name;
        $_SESSION['Surname'] = $update_surname;
        $_SESSION['Email'] = $update_email;
    }
    
  
    if (!empty($_POST['old_pass']) && !empty($_POST['new_pass']) && !empty($_POST['confirm_pass'])) {
        $old_pass = $_POST['old_pass'];
        $new_pass = $_POST['new_pass'];
        $confirm_pass = $_POST['confirm_pass'];

      
        if ($new_pass === $confirm_pass) {
         
            $query = $connection->prepare("SELECT password FROM users WHERE id = :id");
            $query->bindParam(":id", $user_id, PDO::PARAM_INT);
            $query->execute();
            $user = $query->fetch(PDO::FETCH_ASSOC);

          
            if (password_verify($old_pass, $user['password'])) {
               
                $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
                
                $update_pass_query = $connection->prepare("UPDATE `users` SET password = :password WHERE id = :id");
                $update_pass_query->bindParam(":password", $hashed_pass, PDO::PARAM_STR);
                $update_pass_query->bindParam(":id", $user_id, PDO::PARAM_INT);
                $update_pass_query->execute();
                
                echo 'Password updated successfully.';
            } else {
                echo 'Old password is incorrect.';
            }
        } else {
            echo 'New password and confirm password do not match.';
        }
    }

  
    if (isset($_FILES['update_image'])) {
        $update_image = $_FILES['update_image']['name'];
        $update_image_size = $_FILES['update_image']['size'];
        $update_image_tmp_name = $_FILES['update_image']['tmp_name'];
        $update_image_folder = 'ProfilePictures/' . $update_image;
        
    
        if (!empty($update_image)) {
            
            if ($update_image_size > 2000000) {
                echo 'Image is too large';
            } else {
               
                try {
                    $query = $connection->prepare("UPDATE `users` SET image = :image WHERE id = :id");
                    $query->bindParam(":image", $update_image, PDO::PARAM_STR);
                    $query->bindParam(":id", $user_id, PDO::PARAM_INT);
        
                   
                    if ($query->execute()) {
                     
                        move_uploaded_file($update_image_tmp_name, $update_image_folder);
                        echo '<div class="alert alert-success">Image updated successfully!</div>';

                    } else {
                        echo '<div class="alert alert-danger">Failed to update image.</div>';

                    }
                } catch (PDOException $e) {
                    echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';

                }
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="images/sslogo.png" type="image/png">
    <title>Profile</title>

 
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="editProfile.css">
  
</head>
<body class="bg-light">
<div class="container mt-5">

    <div class="card p-4 shadow-sm">
        <div class="row">
            <div class="col-md-4 text-center">
                <?php
                $query = $connection->prepare("SELECT * FROM users WHERE id = :id");
                $query->bindParam(":id", $user_id, PDO::PARAM_INT);
                $query->execute();
                $user = $query->fetch(PDO::FETCH_ASSOC);

                if ($user) {
                    if ($user['image'] == '') {
                        echo '<img src="ProfilePictures/Screenshot 2025-02-03 091224.png" class="rounded-circle img-fluid" alt="Profile Picture">';       
                    } else {
                        echo '<img src="ProfilePictures/' . htmlspecialchars($user['image']) . '" class="rounded-circle img-fluid " alt="Profile Picture">';
                    }
                ?>
            </div>
                <div class="col-md-8">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="update_name">Username:</label>
                            <input type="text" name="update_name" value="<?php echo htmlspecialchars($user['Name']); ?>" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="update_surname">Surname:</label>
                            <input type="text" name="update_surname" value="<?php echo htmlspecialchars($user['Surname']); ?>" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="update_email">Email:</label>
                            <input type="text" name="update_email" value="<?php echo htmlspecialchars($user['Email']); ?>" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="update_image">Update Picture:</label>
                            <input type="file" name="update_image" class="form-control-file">
                        </div>

                        <div class="form-group">
                            <label for="update_pass">Old Password:</label>
                            <input type="password" name="old_pass" placeholder="Enter previous password" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="new_pass">New Password:</label>
                            <input type="password" name="new_pass" placeholder="Enter new password" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="confirm_pass">Confirm Password:</label>
                            <input type="password" name="confirm_pass" placeholder="Confirm new password" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary btn-block" name=UpdateProfile>Update Profile</button>
                        <a href="homepage.php" class="btn btn-danger btn-block mt-3">Go Back</a>
                    </form>
                    <?php
                    } else {
                        echo '<div class="alert alert-warning">No user found with the provided ID.</div>';

                        header("Location:  login.php");
                    }
                    ?>
                </div>
            </div>
        </div>

    </div>


    </body>
    </html>