 <?php
session_start();
include('config.php');

if (!isset($_SESSION['UserID']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['delete_user'])) {
    $deleteId = $_GET['delete_user'];
    $stmt = $connection->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$deleteId]);
    header("Location: adminDashboard.php");
    exit();
}

if (isset($_GET['delete_product'])) {
    $deleteProductId = $_GET['delete_product'];
    $stmt = $connection->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$deleteProductId]);
    header("Location: adminDashboard.php");
    exit();
}

$userQuery = $connection->prepare("SELECT * FROM users");
$userQuery->execute();
$users = $userQuery->fetchAll(PDO::FETCH_ASSOC);

$productsQuery = $connection->prepare("SELECT * FROM products");
$productsQuery->execute();
$products = $productsQuery->fetchAll(PDO::FETCH_ASSOC);

$todayOrdersQuery = $connection->prepare("SELECT * FROM orders WHERE DATE(OrderDate) = CURDATE()");
$todayOrdersQuery->execute();
$todayOrders = $todayOrdersQuery->fetchAll(PDO::FETCH_ASSOC);

$allOrdersQuery = $connection->prepare("SELECT * FROM orders ORDER BY OrderDate DESC");
$allOrdersQuery->execute();
$allOrders = $allOrdersQuery->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 40px;
        }

        h2 {
            color: #34495e;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px 14px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f0f2f5;
            color: #333;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .delete-btn {
            color: #e74c3c;
            text-decoration: none;
            font-weight: bold;
        }

        .delete-btn:hover {
            text-decoration: underline;
        }

        .section {
            margin-top: 40px;
        }

        .no-data {
            padding: 10px;
            color: #999;
        }

        th.image-col, td.image-col {
            width: 80px;
            max-width: 80px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        @media screen and (max-width: 768px) {
            table {
                font-size: 14px;
            }

            th, td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Admin Dashboard</h1>

        <div class="section">
            <h2>Users (<?= count($users) ?>)</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Surname</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created</th>
                        <th class="image-col">Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['id']) ?></td>
                            <td><?= htmlspecialchars($user['Name']) ?></td>
                            <td><?= htmlspecialchars($user['Surname']) ?></td>
                            <td><?= htmlspecialchars($user['Email']) ?></td>
                            <td><?= htmlspecialchars($user['role']) ?></td>
                            <td><?= htmlspecialchars($user['Created']) ?></td>
                            <td class="image-col"><?= htmlspecialchars($user['image']) ?></td>
                            <td>
                                <a class="delete-btn" href="adminDashboard.php?delete_user=<?= $user['id'] ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="section">
            <h2>Today's Orders (<?= count($todayOrders) ?>)</h2>
            <?php if (count($todayOrders)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Seller ID</th>
                            <th>Product</th>
                            <th>Buyer</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Date</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>City</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($todayOrders as $order): ?>
                            <tr>
                                <td><?= htmlspecialchars($order['OrderID']) ?></td>
                                <td><?= htmlspecialchars($order['SellerID']) ?></td>
                                <td><?= htmlspecialchars($order['ProductName']) ?></td>
                                <td><?= htmlspecialchars($order['FirstName'] . ' ' . $order['LastName']) ?></td>
                                <td><?= htmlspecialchars($order['Quantity']) ?></td>
                                <td>R<?= htmlspecialchars($order['TotalAmount']) ?></td>
                                <td><?= htmlspecialchars($order['PaymentMethod']) ?></td>
                                <td><?= htmlspecialchars($order['OrderDate']) ?></td>
                                <td><?= htmlspecialchars($order['Email']) ?></td>
                                <td><?= htmlspecialchars($order['ContactNumber']) ?></td>
                                <td><?= htmlspecialchars($order['City']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-data">No orders placed today.</p>
            <?php endif; ?>
        </div>

        <div class="section">
            <h2>All Orders (<?= count($allOrders) ?>)</h2>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Seller ID</th>
                        <th>Product</th>
                        <th>Buyer</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Date</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>City</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allOrders as $order): ?>
                        <tr>
                            <td><?= htmlspecialchars($order['OrderID']) ?></td>
                            <td><?= htmlspecialchars($order['SellerID']) ?></td>
                            <td><?= htmlspecialchars($order['ProductName']) ?></td>
                            <td><?= htmlspecialchars($order['FirstName'] . ' ' . $order['LastName']) ?></td>
                            <td><?= htmlspecialchars($order['Quantity']) ?></td>
                            <td>R<?= htmlspecialchars($order['TotalAmount']) ?></td>
                            <td><?= htmlspecialchars($order['PaymentMethod']) ?></td>
                            <td><?= htmlspecialchars($order['OrderDate']) ?></td>
                            <td><?= htmlspecialchars($order['Email']) ?></td>
                            <td><?= htmlspecialchars($order['ContactNumber']) ?></td>
                            <td><?= htmlspecialchars($order['City']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="section">
            <h2>Products (<?= count($products) ?>)</h2>
            <?php if (count($products)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User ID</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Discounted Price</th>
                            <th class="image-col">Image</th>
                            <th>Category ID</th>
                            <th>Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= htmlspecialchars($product['id']) ?></td>
                                <td><?= htmlspecialchars($product['userID']) ?></td>
                                <td><?= htmlspecialchars($product['title']) ?></td>
                                <td><?= nl2br(htmlspecialchars($product['description'])) ?></td>
                                <td>R<?= htmlspecialchars($product['price']) ?></td>
                                <td>
                                    <?= $product['discounted_price'] !== null ? 'R' . htmlspecialchars($product['discounted_price']) : '-' ?>
                                </td>
                                <td class="image-col"><?= htmlspecialchars($product['image']) ?></td>
                                <td><?= htmlspecialchars($product['categoryID']) ?></td>
                                <td><?= htmlspecialchars($product['created']) ?></td>
                                <td>
                                    <a class="delete-btn" href="adminDashboard.php?delete_product=<?= $product['id'] ?>" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-data">No products available.</p>
            <?php endif; ?>
        </div>

    </div>
</body>
</html>