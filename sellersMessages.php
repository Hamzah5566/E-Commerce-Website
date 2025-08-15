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

$stmt = $connection->prepare("
    SELECT DISTINCT 
        m.product_id, 
        m.sender_id AS buyer_id, 
        u.Name AS buyer_name, 
        pr.title AS product_title
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    JOIN products pr ON m.product_id = pr.id
    WHERE m.receiver_id = ?
    ORDER BY m.product_id
");
$stmt->execute([$user_id]);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Messages from Buyers</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f8;
            padding: 30px;
        }

        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }

        .message-container {
            max-width: 800px;
            margin: auto;
        }

        .buyer-message {
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .buyer-message p {
            margin: 10px 0;
            color: #444;
        }

        .buyer-message a {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            color: #fff;
            background-color: #007bff;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .buyer-message a:hover {
            background-color: #0056b3;
        }

        .no-messages {
            text-align: center;
            font-size: 1.1em;
            color: #777;
        }

        .message-container {
    max-width: 800px;
    margin: 100px auto 0 auto; 
}

        
    </style>
</head>
<body>
    <div class="message-container">
        <h2>Messages</h2>

        <?php
        if ($stmt->rowCount() > 0) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<div class='buyer-message'>";
                echo "<p><strong>Buyer:</strong> " . htmlspecialchars($row['buyer_name']) . "</p>";
                echo "<p><strong>Product:</strong> " . htmlspecialchars($row['product_title']) . "</p>";
                echo "<a href='sellersResponse.php?product_id=" . $row['product_id'] . "&receiver_id=" . $row['buyer_id'] . "'>View Conversation</a>";
                echo "</div>";
            }
        } else {
            echo "<p class='no-messages'>No messages yet from buyers.</p>";
        }
        ?>
    </div>
</body>
</html>