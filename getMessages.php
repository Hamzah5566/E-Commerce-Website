 <?php
session_start();
include('config.php');


if (!isset($_SESSION['UserID'])) {
  
    header("Location: login.php");
    exit();
}


$user_id = $_SESSION['UserID'];


if (isset($_GET['product_id']) && isset($_GET['receiver_id'])) {
    $product_id = $_GET['product_id'];
    $receiver_id = $_GET['receiver_id'];
    $sender_id = $user_id; 

   
    $stmt = $connection->prepare("
        SELECT * FROM messages 
        WHERE product_id = ? 
        AND (
            (sender_id = ? AND receiver_id = ?) OR 
            (sender_id = ? AND receiver_id = ?)
        ) 
        ORDER BY sent_at ASC
    ");
    
    $stmt->execute([$product_id, $sender_id, $receiver_id, $receiver_id, $sender_id]);

    if ($stmt->rowCount() > 0) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  
            $is_sender = $row['sender_id'] == $sender_id;
            ?>
            <div class="message <?= $is_sender ? 'sender' : 'receiver' ?>">
                <p><strong><?= $is_sender ? 'You' : 'Seller' ?>:</strong> <?= htmlspecialchars($row['message_text']) ?></p>
                <p><small><?= $row['sent_at'] ?></small></p> 
            </div>
            <?php
        }
    } else {
        echo "<p>No messages yet.</p>";
    }
}
?>