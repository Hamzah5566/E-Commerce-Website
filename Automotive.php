 <?php
session_start();
include('config.php');


if (isset($_SESSION['UserID'])) {
    $user_id = $_SESSION['UserID'];

    if (isset($_POST['add_to_cart'])) {
        $product_name = $_POST['product_name'];
        $product_price = $_POST['product_price'];
        $product_image = $_POST['product_image'];
        $product_id = $_POST['product_id'];

        $stmt = $connection->prepare("SELECT * FROM cart WHERE Name = ? AND userID = ?");
        $stmt->execute([$product_name, $user_id]);

        if ($stmt->rowCount() > 0) {
            $message[] = "Product already added to cart";
        } else {
            $insert = $connection->prepare("INSERT INTO cart (userID, Name, Price, Image, ProductID) VALUES (?, ?, ?, ?, ?)");
            $insert->execute([$user_id, $product_name, $product_price, $product_image, $product_id]);
            header("Location: cart.php");
            exit();
        }
    }
} else {
    $message[] = "Please log in to add products to the cart.";
}
include('mainheader.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
     

        .message {
            text-align: center;
            background: #ffcccc;
            color: #990000;
            padding: 10px;
            margin: 10px;
            border-radius: 5px;
        }

        /* Modal Styling */
        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #fff;
            padding: 20px;
            width: 400px;
            max-width: 95%;
            border-radius: 10px;
            position: relative;
        }

        .modal-header {
            margin-bottom: 10px;
        }

        .modal-close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 24px;
            cursor: pointer;
        }

        .modal-body textarea {
            width: 100%;
            height: 80px;
            padding: 10px;
            margin-top: 10px;
            font-size: 1rem;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .messages {
            height: 150px;
            overflow-y: auto;
            background: #f1f1f1;
            padding: 10px;
            margin-bottom: 10px;
            font-size: 0.9rem;
            border-radius: 5px;
        }

        .messages div {
            margin-bottom: 5px;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: auto;
            padding: 20px;
            padding-top: 70px;
        }

        .products {
            padding: 20px 0;
        }

        .products h1 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 2.5rem;
            color: #333;
        }

        .box-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }

        .box {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .box:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        }

        .box img {
            width: 100%;
            height: 200px;
            object-fit: contain;
            border-radius: 10px;
        }

        .box h3 {
            margin: 15px 0 10px;
            font-size: 1.2rem;
            color: #444;
        }

        .price {
            color: #e91e63;
            font-weight: 600;
            font-size: 1.1rem;
            margin: 5px 0;
        }

        .product-id {
            font-size: 0.9rem;
            color: #888;
            margin-bottom: 10px;
        }

        .description {
            font-size: 0.95rem;
            color: #666;
            margin-bottom: 15px;
            min-height: 50px;
        }

        .btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 0.95rem;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #45a049;
        }

        .message {
            text-align: center;
            color: #2e7d32;
            font-weight: bold;
            margin-bottom: 20px;
            background-color: #fff;
            padding: 10px;
            border-radius: 5px;
            position: relative;
            z-index: 9999;
            font-size: 1.1rem;
            top: 0;
            width: 80%;
            opacity: 1;
            transition: opacity 1s ease-out;
        }

        .hidden {
            opacity: 0;
        }

      
        .seller-message {
            text-align: right;
            background-color: #dff0d8; 
            padding: 10px;
            border-radius: 5px;
            margin: 5px;
            max-width: 80%;
            display: inline-block;
            clear: both;
        }


       
        .buyer-message {
            text-align: left;
            background-color: #f2f2f2; 
            padding: 10px;
            border-radius: 5px;
            margin: 5px;
            max-width: 80%;
            display: inline-block;
        }

       
    </style>
</head>
<body>

<?php
if (!empty($message)) {
    foreach ($message as $msg) {
        echo "<div class='message'>$msg</div>";
    }
}
?>

<div class="container">
    <section class="products">
        <h1 class="heading">Automotive</h1>


        <div class="box-container">
            <?php
            $stmt = $connection->query("SELECT * FROM `products` WHERE `categoryID` = 6");

            if ($stmt && $stmt->rowCount() > 0) {
                while ($fetch_product = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    <form action="" method="post">
                        <div class="box">
                            <img src="ProductImages/<?php echo htmlspecialchars($fetch_product['image']); ?>" alt="">
                            <h3><?php echo htmlspecialchars($fetch_product['title']); ?></h3>
                            <div class="price">R<?php echo htmlspecialchars($fetch_product['price']); ?></div>
                            <div class="description"><?php echo htmlspecialchars($fetch_product['description']); ?></div>

                            <input type="hidden" name="seller_id" value="<?php echo $fetch_product['userID']; ?>">
                            <input type="hidden" name="product_id" value="<?php echo $fetch_product['id']; ?>">
                            <input type="hidden" name="product_name" value="<?php echo $fetch_product['title']; ?>">
                            <input type="hidden" name="product_price" value="<?php echo $fetch_product['price']; ?>">
                            <input type="hidden" name="product_image" value="<?php echo $fetch_product['image']; ?>">

                            <input type="submit" class="btn" value="Add to Cart" name="add_to_cart">

                            <button type="button" class="btn" onclick="openModal(<?php echo $fetch_product['id']; ?>, <?php echo $fetch_product['userID']; ?>)">
                                <i class="fas fa-envelope"></i> Message Seller
                            </button>
                        </div>
                    </form>
                    <?php
                }
            } else {
                echo "<p>No products found.</p>";
            }
            ?>
        </div>
    </section>
</div>


<div id="messageModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <span class="modal-close" onclick="closeModal()">&times;</span>
            <h2>Send Message</h2>
        </div>
        <div class="modal-body">
            <input type="hidden" id="modal_product_id">
            <input type="hidden" id="modal_receiver_id">

            <div class="messages" id="messageBox">
          
            </div>
            <textarea id="messageInput" placeholder="Type your message" required></textarea><br>
            <button class="btn" id="sendMessageBtn">Send Message</button>
        </div>
    </div>
</div>

<script>
function openModal(productId, receiverId) {
    document.getElementById('modal_product_id').value = productId;
    document.getElementById('modal_receiver_id').value = receiverId;

    document.getElementById('messageModal').style.display = 'flex';
    loadMessages(productId, receiverId);
}

function closeModal() {
    document.getElementById('messageModal').style.display = 'none';
}

function loadMessages(productId, receiverId) {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'getMessages.php?product_id=' + productId + '&receiver_id=' + receiverId, true);
    xhr.onload = function () {
        if (xhr.status === 200) {
            document.getElementById('messageBox').innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}

document.getElementById('sendMessageBtn').addEventListener('click', function () {
    const productId = document.getElementById('modal_product_id').value;
    const receiverId = document.getElementById('modal_receiver_id').value;

    const messageText = document.getElementById('messageInput').value;

  
    if (messageText.trim() === "") {
        alert("Please type a message.");
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'sendMessage.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function () {
        if (xhr.status === 200) {
            loadMessages(productId, receiverId);  
            document.getElementById('messageInput').value = '';  
        }
    };
    xhr.send('product_id=' + productId + '&receiver_id=' + receiverId + '&message_text=' + encodeURIComponent(messageText));
});

</script>

<script>
    setTimeout(function () {
        document.querySelectorAll('.message').forEach(function(messageDiv) {
            messageDiv.classList.add('hidden');
            setTimeout(() => messageDiv.remove(), 1000); 
        });
    }, 3000); 
</script>


<div style="text-align: center; margin: 40px 0;">
    <a href="index.php" class="btn">← Back</a>
</div>


</body>
</html>