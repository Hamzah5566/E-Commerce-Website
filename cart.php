 <?php
session_start();

include('config.php');

if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['UserID'];

if (isset($_GET['add']) && isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    $select_product = $connection->prepare("SELECT * FROM products WHERE id = ?");
    $select_product->execute([$product_id]);

    if ($select_product->rowCount() > 0) {
        $product = $select_product->fetch(PDO::FETCH_ASSOC);

        $check_cart = $connection->prepare("SELECT * FROM cart WHERE ProductID = ? AND userID = ?");
        $check_cart->execute([$product['id'], $user_id]);

        if ($check_cart->rowCount() > 0) {
            $_SESSION['message'] = 'Product is already in your cart!';
        } else {
            $insert_cart = $connection->prepare("INSERT INTO cart (ProductID, Name, Price, Image, userID) VALUES (?, ?, ?, ?, ?)");
            $insert_cart->execute([$product['id'], $product['Name'], $product['Price'], $product['Image'], $user_id]);
            $_SESSION['message'] = 'Product added to cart!';
        }

        header("Location: cart.php");
        exit();
    } else {
        $_SESSION['message'] = 'Product not found.';
        header("Location: cart.php");
        exit();
    }
}

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];

    $delete_stmt = $connection->prepare("DELETE FROM cart WHERE id = ? AND userID = ?");
    $delete_stmt->execute([$delete_id, $user_id]);

    $_SESSION['message'] = 'Item removed from cart!';
    header("Location: cart.php");
    exit();
}

include('mainheader.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --light-bg: #f8f9fa;
            --dark-text: #343a40;
            --border-color: #dee2e6;
            --white: #ffffff;
            --shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--light-bg);
            margin: 0;
            padding-top: 60px;
            color: var(--dark-text);
        }

        .container {
            width: 95%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: var(--white);
            border-radius: 8px;
            box-shadow: var(--shadow);
        }

        .heading {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 30px;
            color: var(--primary-color);
            position: relative;
            padding-bottom: 10px;
        }

        .heading::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--primary-color);
            border-radius: 2px;
        }

        .shopping-cart {
            overflow-x: auto;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            min-width: 600px;
        }

        .cart-table th,
        .cart-table td {
            border: 1px solid var(--border-color);
            padding: 12px 15px;
            text-align: center;
            vertical-align: middle;
        }

        .cart-table thead {
            background-color: var(--primary-color);
            color: var(--white);
        }

        .cart-table th {
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .cart-table tbody tr:nth-child(even) {
            background-color: var(--light-bg);
        }

        .cart-table img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            vertical-align: middle;
        }

        .product-name {
            font-weight: 600;
            color: var(--dark-text);
        }

        .quantity-input {
            width: 60px;
            padding: 8px;
            text-align: center;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            -moz-appearance: textfield;
        }

        .quantity-input::-webkit-outer-spin-button,
        .quantity-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .delete-btn {
            color: var(--danger-color);
            text-decoration: none;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: color 0.2s ease;
        }

        .delete-btn:hover {
            opacity: 0.8;
        }

        .total-row td {
            font-size: 1.1rem;
            font-weight: 700;
            padding: 15px;
            background-color: var(--light-bg);
            border-top: 2px solid var(--border-color);
        }

        .total-row .total-label {
            text-align: right;
        }

        .total-row .total-amount {
            text-align: right;
        }

        .cart-actions {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px dashed var(--border-color);
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
            flex-grow: 1;
            min-width: 200px;
        }

        .btn-continue {
            background-color: var(--secondary-color);
            color: var(--white);
        }

        .btn-continue:hover {
            background-color: #5a6268;
        }

        .btn-checkout {
            background-color: var(--success-color);
            color: var(--white);
        }

        .btn-checkout:hover {
            background-color: #218838;
        }

        .empty-cart-message {
            text-align: center;
            padding: 50px;
            font-size: 1.2rem;
            color: var(--secondary-color);
            border: 1px dashed var(--border-color);
            border-radius: 8px;
            margin-top: 30px;
        }

        .message {
            background-color: var(--info-color);
            color: var(--white);
            padding: 10px 20px;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .container {
                width: 98%;
                padding: 15px;
            }

            .heading {
                font-size: 2rem;
            }

            .cart-table th,
            .cart-table td {
                padding: 8px 10px;
                font-size: 0.9rem;
            }

            .cart-table img {
                width: 60px;
                height: 60px;
            }

            .quantity-input {
                width: 50px;
                padding: 5px;
            }

            .btn {
                font-size: 0.9rem;
                padding: 10px 20px;
                min-width: unset;
            }

            .cart-actions {
                flex-direction: column;
                align-items: stretch;
            }
        }

        @media (max-width: 480px) {
            .heading {
                font-size: 1.8rem;
            }

            .cart-table th,
            .cart-table td {
                font-size: 0.8rem;
            }

            .delete-btn {
                font-size: 0.8rem;
            }

            .cart-table th:nth-child(1), .cart-table td:nth-child(1) {
                display: none;
            }

            .cart-table .total-row {
                display: flex;
                flex-direction: column;
                border-top: none;
                background-color: var(--light-bg);
                margin-top: 15px;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: var(--shadow);
            }

            .cart-table .total-row td {
                display: flex;
                width: 100%;
                padding: 10px 20px;
                border: none;
                text-align: left;
                font-size: 1rem;
            }

            .cart-table .total-row .total-label {
                justify-content: flex-start;
                border-bottom: 1px dashed var(--border-color);
                padding-bottom: 10px;
            }

            .cart-table .total-row .total-amount {
                justify-content: flex-end;
                font-size: 1.4rem;
                color: var(--primary-color);
                padding-top: 10px;
            }
        }
    </style>
</head>
<body>

<div class='container'>
    <section class="shopping-cart">
        <h1 class="heading">Your Shopping Cart</h1>

        <?php
        if (isset($_SESSION['message'])) {
            echo '<div class="message">' . htmlspecialchars($_SESSION['message']) . '</div>';
            unset($_SESSION['message']);
        }
        ?>

        <div class="table-responsive">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $select_cart = $connection->prepare("SELECT * FROM cart WHERE userID = ?");
                    $select_cart->execute([$user_id]);

                    $total_price = 0;

                    if ($select_cart->rowCount() > 0) {
                        while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                            $total_price += $fetch_cart['Price'];
                            ?>
                            <tr>
                                <td><img src="ProductImages/<?php echo htmlspecialchars($fetch_cart['Image']); ?>" alt="Product Image"></td>
                                <td class="product-name"><?php echo htmlspecialchars($fetch_cart['Name']); ?></td>
                                <td>
                                    <input type="number" value="1" min="1" disabled class="quantity-input">
                                </td>
                                <td>R<?php echo number_format($fetch_cart['Price'], 2); ?></td>
                                <td>
                                    <a href="cart.php?delete=<?php echo $fetch_cart['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to remove this item from your cart?');">
                                        <i class="bi bi-trash"></i> Remove
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }

                        $_SESSION['total_price'] = $total_price;
                        ?>
                        <tr class="total-row">
                            <td colspan="4" class="total-label">Total:</td>
                            <td class="total-amount">R<?php echo number_format($total_price, 2); ?></td>
                        </tr>
                        <?php
                    } else {
                        echo '<tr><td colspan="5" class="empty-cart-message">Your cart is empty.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="cart-actions">
            <button class="btn btn-continue" onclick="window.location.href='homepage.php';">
                <i class="bi bi-arrow-left-circle"></i> Continue Shopping
            </button>
            <?php if ($select_cart->rowCount() > 0): ?>
                <button class="btn btn-checkout" onclick="window.location.href='checkout.php';">
                    Proceed to Checkout <i class="bi bi-arrow-right-circle"></i>
                </button>
            <?php endif; ?>
        </div>

    </section>
</div>
</body>
</html