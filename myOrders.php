 <?php
session_start();
include('config.php');
include('mainheader.php');


if (!isset($_SESSION['UserID'])) {
     header('Location: login.php');
     exit();
}

$user_id = $_SESSION['UserID'];  


$sql = "SELECT CheckoutID, ProductName, TotalAmount FROM orders WHERE BuyerID = :buyerid ORDER BY CheckoutID DESC";
$stmt = $connection->prepare($sql);
$stmt->execute(['buyerid' => $user_id]);
$rawOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);


$orders = [];
foreach ($rawOrders as $order) {
    $orders[$order['CheckoutID']][] = $order;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link rel="stylesheet" href="myOrders.css">
</head>
<body>
    <h2 style="text-align:center;">My Orders</h2>
    <div class="container">
        <?php if (count($orders) > 0): ?>
            <?php foreach ($orders as $checkoutId => $items): ?>
                <h3>Order ID: <?php echo htmlspecialchars($checkoutId); ?></h3>
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Total Price (R)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['ProductName']); ?></td>
                                <td><?php echo number_format($row['TotalAmount'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <hr>
            <?php endforeach; ?>
        <?php else: ?>
            <table>
                <tr>
                    <td colspan="2" style="text-align:center;">No orders found.</td>
                </tr>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>