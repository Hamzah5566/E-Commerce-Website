 <?php
session_start();
include('config.php');

if (isset($_SESSION['UserID']) && isset($_POST['product_id'], $_POST['receiver_id'], $_POST['message_text'])) {
    $sender_id = $_SESSION['UserID'];
    $product_id = $_POST['product_id'];
    $receiver_id = $_POST['receiver_id'];
    $message = trim($_POST['message_text']);

    if (!empty($message)) {
        $stmt = $connection->prepare("INSERT INTO messages (sender_id, receiver_id, product_id, message_text, sent_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$sender_id, $receiver_id, $product_id, $message]);
        echo "Message sent.";
    } else {
        echo "Empty message.";
    }
} else {
    echo "Invalid input.";
}
?>