 <?php
session_start();
include('config.php');

if (isset($_SESSION['UserID'])) {
    header("Location: homepage.php");
    exit();
}

if (isset($_POST['login'])) {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'];

    if ($email && $password) {
        $query = $connection->prepare("SELECT * FROM users WHERE Email = :email");
        $query->bindParam(":email", $email, PDO::PARAM_STR);
        $query->execute();

        if ($query->rowCount() === 1) {
            $user = $query->fetch(PDO::FETCH_ASSOC);

            if (password_verify($password, $user['Password'])) {
                $_SESSION['UserID'] = $user['id'];
                $_SESSION['Email'] = $user['Email'];
                $_SESSION['Name'] = $user['Name'];
                $_SESSION['image'] = $user['image'];
                $_SESSION['role'] = $user['role']; 

              
                if ($user['role'] === 'admin') {
                    header("Location: adminDashboard.php"); 
                } else {
                    header("Location: homepage.php"); 
                }
                exit();
            } else {
                echo '<script>alert("Incorrect password!");</script>';
            }
        } else {
            echo '<script>alert("Email not found!");</script>';
        }
    } else {
        echo '<script>alert("Please enter a valid email and password.");</script>';
    }
}
?>


<?php include('mainheader.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>Login</title>
</head>
<body>
    <div class="heading">
        <h1>Sellitza</h1>
    </div>
    <div class="container">
        <h2>Login</h2>
        <form method="POST" action="login.php" name="login-form">
            <div class="form-element">
                <input type="email" name="email" required placeholder="Email" />
            </div>
            <div class="form-element">
                <input type="password" name="password" required placeholder="Password" minlength="8" />
            </div>
            <button type="submit" name="login" value="login">Login</button>
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </form>
    </div>
</body>
</html>