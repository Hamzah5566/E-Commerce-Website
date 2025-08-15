 <?php
session_start();
include('config.php');

if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_id = $_SESSION['UserID'];
    $receiver_id = $_POST['receiver_id'];
    $product_id = $_POST['product_id'];
    $message_text = $_POST['message_text'];

    $stmt = $connection->prepare("
        INSERT INTO messages (product_id, sender_id, receiver_id, message_text, sent_at)
        VALUES (?, ?, ?, ?, NOW())
    ");
    $stmt->execute([$product_id, $sender_id, $receiver_id, $message_text]);

    header("Location: sellerResponse.php?product_id=$product_id&receiver_id=$receiver_id");
    exit();
}
?>