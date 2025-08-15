 <?php
session_start();
include('config.php');
include('mainheader.php');


if (!isset($_SESSION['UserID'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['UserID'];  


$sql = "SELECT ProductName, TotalAmount FROM orders WHERE SellerID= :sellerid";
$stmt = $connection->prepare($sql);
$stmt->execute(['sellerid' => $user_id]);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    <h2 style="text-align:center;">Products Sold</h2>
    <div class="container">
    <table >
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Total Price (R)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($result) > 0): ?>
                <?php foreach ($result as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['ProductName']); ?></td>
                        <td><?php echo number_format($row['TotalAmount'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="2" style="text-align:center;">No orders found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
            </div>
</body>
</html>