 <?php
session_start();
include('config.php');
include('mainheader.php');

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
            $message[] = "Product added to cart successfully";
        }
    }
} else {
    $message[] = "Please log in to add products to the cart.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <style>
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
        <h1 class="heading">All Products</h1>

        <div class="box-container">
            <?php
            $stmt = $connection->query("SELECT * FROM `products` WHERE `categoryID` = 1");

            if ($stmt && $stmt->rowCount() > 0) {
                while ($fetch_product = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    <form action="" method="post">
                        <div class="box">
                            <img src="ProductImages/<?php echo htmlspecialchars($fetch_product['image']); ?>" alt="">
                            <h3><?php echo htmlspecialchars($fetch_product['title']); ?></h3>
                            <div class="price">R<?php echo htmlspecialchars($fetch_product['price']); ?></div>
                            

                            <div class="description"><?php echo htmlspecialchars($fetch_product['description']); ?></div>

                          
                            <input type="hidden" name="product_name" value="<?php echo $fetch_product['title']; ?>">
                            <input type="hidden" name="product_price" value="<?php echo $fetch_product['price']; ?>">
                            <input type="hidden" name="product_image" value="<?php echo $fetch_product['image']; ?>">

                            <input type="submit" class="btn" value="Add to Cart" name="add_to_cart">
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

<script>
    window.onload = function() {
        var message = document.querySelector('.message');
        if (message) {
            setTimeout(function() {
                message.classList.add('hidden');
            }, 2000);
        }
    }
</script>

</body>
</html>