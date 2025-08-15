 <?php
session_start();
include('config.php');
include('mainheader.php');

if (isset($_SESSION['UserID'])) {
    $user_id = $_SESSION['UserID'];

 
    if (isset($_GET['product_id'])) {
        $product_id = $_GET['product_id'];

     
        $stmt = $connection->prepare("SELECT userID FROM products WHERE id = ?");
        $stmt->execute([$product_id]);

        if ($stmt->rowCount() > 0) {
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            $seller_id = $product['userID'];

        
            if ($user_id == $seller_id) {
             
                header("Location: view_messages.php?product_id=$product_id&seller_id=$seller_id");
                exit();
            }

       
            if (isset($_POST['send_message'])) {
                $message = $_POST['message'];

          
                $stmt = $connection->prepare("INSERT INTO messages (sender_id, receiver_id, product_id, message) VALUES (?, ?, ?, ?)");
                $stmt->execute([$user_id, $seller_id, $product_id, $message]);

             
                header("Location: view_messages.php?product_id=$product_id&seller_id=$seller_id");
                exit();
            }
        } else {
          
            header("Location: products.php");
            exit();
        }
    } else {
     
        header("Location: products.php");
        exit();
    }
} else {
   
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Seller</title>
</head>
<body>

<h2>Send Message to Seller</h2>

<form action="" method="post">
    <textarea name="message" placeholder="Type your message" required></textarea><br>
    <input type="submit" name="send_message" value="Send Message">
</form>

</body>
</html>