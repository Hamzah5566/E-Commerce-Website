 <?php
session_start();


if (!isset($_SESSION['UserID'])) {
 
    header('Location: login.php');
    exit;
}


echo "Welcome, User with ID: " . $_SESSION['UserID'];
?>