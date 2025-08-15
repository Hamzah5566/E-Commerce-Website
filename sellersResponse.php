 <?php
session_start();
include('config.php');
include('mainheader.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['UserID'];
$success_message = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message_text'], $_POST['product_id'], $_POST['receiver_id'])) {
    $message_text = trim($_POST['message_text']);
    $product_id = $_POST['product_id'];
    $receiver_id = $_POST['receiver_id'];
    $sender_id = $user_id;

    if ($receiver_id != $sender_id) {
        $insert_stmt = $connection->prepare("INSERT INTO messages (product_id, sender_id, receiver_id, message_text, sent_at) VALUES (?, ?, ?, ?, NOW())");
        if ($insert_stmt->execute([$product_id, $sender_id, $receiver_id, $message_text])) {
            $success_message = "✅ Message sent successfully!";
        }
    }
}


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
    ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Conversation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f9fb;
            padding: 20px;
        }

        h3 {
            text-align: center;
            color: #333;
        }

        .conversation-container {
            max-width: 700px;
            margin: 100px auto 0 auto;
        }

        .message {
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 10px;
            max-width: 80%;
            clear: both;
        }

        .sender {
            background-color: #d1e7dd;
            float: right;
            text-align: right;
        }

        .receiver {
            background-color: #f8d7da;
            float: left;
        }

        .message p {
            margin: 5px 0;
        }

        .message small {
            color: #666;
        }

        .clear {
            clear: both;
        }

        form {
            margin-top: 30px;
            text-align: center;
        }

        textarea {
            width: 90%;
            height: 100px;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
            resize: none;
        }

        button {
            margin-top: 10px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .no-message {
            text-align: center;
            color: #888;
            margin-top: 20px;
        }

        .success-message {
            text-align: center;
            color: green;
            font-weight: bold;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="conversation-container">
        <h3>Conversation</h3>

        <?php if (!empty($success_message)): ?>
            <p class="success-message"><?= htmlspecialchars($success_message) ?></p>
        <?php endif; ?>

        <?php
        if ($stmt->rowCount() > 0) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $is_sender = $row['sender_id'] == $sender_id;
                ?>
                <div class="message <?= $is_sender ? 'sender' : 'receiver' ?>">
                    <p><?= htmlspecialchars($row['message_text']) ?></p>
                    <p><small><?= $row['sent_at'] ?></small></p>
                </div>
                <div class="clear"></div>
                <?php
            }
        } else {
            echo "<p class='no-message'>No messages yet.</p>";
        }

     
        if ($user_id == $receiver_id) {
            echo "<p class='no-message'>You cannot respond to yourself.</p>";
        } else {
        ?>
            <h3>Respond</h3>
            <form method="POST">
                <textarea name="message_text" placeholder="Type your response here..." required></textarea><br>
                <input type="hidden" name="product_id" value="<?= htmlspecialchars($product_id) ?>">
                <input type="hidden" name="receiver_id" value="<?= htmlspecialchars($receiver_id) ?>">
                <button type="submit">Send Response</button>
            </form>
        <?php } ?>
    </div>
</body>
</html>
<?php } ?>