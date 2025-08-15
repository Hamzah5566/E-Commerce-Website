 <?php
include('config.php');
include('mainheader.php');

if (isset($_POST['register'])) {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $surname = filter_input(INPUT_POST, 'surname', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $image = $_FILES['profilePicture']['name']; 
    $image_tmp_name = $_FILES['profilePicture']['tmp_name']; 
    $image_folder = 'ProfilePictures/' . $image;

    
    $passwordPattern = "/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[\W_]).{8,}$/";

    if ($password !== $confirm_password) {
        echo '<script>alert("Passwords do not match!"); window.location.href="register.php";</script>';
        exit();
    } elseif (!preg_match($passwordPattern, $password)) {
        echo '<script>alert("Password must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character."); window.location.href="register.php";</script>';
        exit(); 
    }

    $password_hash = password_hash($password, PASSWORD_BCRYPT);

    $query = $connection->prepare("SELECT * FROM users WHERE email = :email");
    $query->bindParam(":email", $email, PDO::PARAM_STR);
    $query->execute();

    if ($query->rowCount() > 0) {
        echo '<script>alert("The email address is already registered!");</script>';
    } else {
        $query = $connection->prepare("INSERT INTO users (Name, Surname, Email, Password, image) 
                                        VALUES (:name, :surname, :email, :password_hash, :image)");
        $query->bindParam(":name", $name, PDO::PARAM_STR);
        $query->bindParam(":surname", $surname, PDO::PARAM_STR);
        $query->bindParam(":email", $email, PDO::PARAM_STR);
        $query->bindParam(":password_hash", $password_hash, PDO::PARAM_STR);
        $query->bindParam(":image", $image, PDO::PARAM_STR);

        $result = $query->execute();
        if ($result) {
            move_uploaded_file($image_tmp_name, $image_folder);

            
            echo '<script>window.location.href = "login.php";</script>';
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="register.css">
    <link rel="icon" href="images/sslogo.png" type="image/png">
</head>
<body>
    <div class="heading">
        <h1>Sellitza</h1>
    </div>
    <div class="container">
        <h2>Sign Up</h2>
        <form method="POST" action="register.php" name="signup-form" enctype="multipart/form-data">
            <div class="form-element">
                <input type="text" name="name" required placeholder="Name"/>
            </div>

            <div class="form-element">
                <input type="text" name="surname" required placeholder="Surname"/>
            </div>

            <div class="form-element">
                <input type="email" name="email" required placeholder="Email"/>
            </div>

            <div class="form-element">
                <input type="password" name="password" required placeholder="Password" />
            </div>

            <div class="form-element">
                <input type="password" name="confirm_password" required placeholder="Confirm Password" />
            </div>

            <div class="form-element">
                <input type="file" name="profilePicture" id="profilePicture"/>   
            </div>

            <button type="submit" name="register" value="register">Register</button>
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </form>
    </div>
</body>
</html>