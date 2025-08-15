 <?php
session_start();

if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['UserID'];

include("mainheader.php");

$message = [];

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    
    $select_image = $connection->prepare("SELECT image FROM products WHERE id = :id AND userID = :userID");
    $select_image->bindParam(":id", $delete_id);
    $select_image->bindParam(":userID", $user_id);
    $select_image->execute();
    $image_data = $select_image->fetch(PDO::FETCH_ASSOC);

    if ($image_data) {
        $delete_product = $connection->prepare("DELETE FROM products WHERE id = :id AND userID = :userID");
        $delete_product->bindParam(":id", $delete_id);
        $delete_product->bindParam(":userID", $user_id);
        if ($delete_product->execute()) {
            $message[] = "Product deleted successfully.";
            if (file_exists('ProductImages/' . $image_data['image'])) {
                unlink('ProductImages/' . $image_data['image']);
            }
        } else {
            $message[] = "Failed to delete product from database.";
        }
    } else {
        $message[] = "Product not found or you don't have permission to delete it.";
    }
}

if (isset($_POST['add_product'])) {
    $p_name = $_POST['p_name'];
    $p_price = $_POST['p_price'];
    $d_price = !empty($_POST['d_price']) ? $_POST['d_price'] : null;
    $p_category = $_POST['p_category'];
    $p_description = $_POST['p_description'];
    
    $p_image = $_FILES['p_image']['name'];
    $p_image_tmp_name = $_FILES['p_image']['tmp_name'];
    $p_image_size = $_FILES['p_image']['size'];
    $p_image_type = $_FILES['p_image']['type'];
    $p_image_error = $_FILES['p_image']['error'];

    $allowed_image_types = ['image/png', 'image/jpg', 'image/jpeg'];
    
    if ($p_image_error === UPLOAD_ERR_OK) {
        if (in_array($p_image_type, $allowed_image_types)) {
            if ($p_image_size < 5000000) {
                $new_image_name = uniqid('product_', true) . '.' . pathinfo($p_image, PATHINFO_EXTENSION);
                $p_image_folder = 'ProductImages/' . $new_image_name;

                if (move_uploaded_file($p_image_tmp_name, $p_image_folder)) {
                    $insert_query = $connection->prepare("
                        INSERT INTO products (userID, title, description, price, discounted_price, image, categoryID)
                        VALUES (:userID, :title, :description, :price, :discounted_price, :image, :categoryID)
                    ");

                    $insert_query->bindParam(":userID", $user_id);
                    $insert_query->bindParam(":title", $p_name);
                    $insert_query->bindParam(":description", $p_description);
                    $insert_query->bindParam(":price", $p_price);
                    $insert_query->bindParam(":discounted_price", $d_price);
                    $insert_query->bindParam(":image", $new_image_name);
                    $insert_query->bindParam(":categoryID", $p_category);

                    if ($insert_query->execute()) {
                        $message = [];
                        $message[] = "Product added successfully.";
                        header("Location: admin.php"); 
                        exit();
                    } else {
                        $message[] = "Failed to insert product into database.";
                        if (file_exists($p_image_folder)) {
                            unlink($p_image_folder);
                        }
                    }
                } else {
                    $message[] = "Failed to upload image to folder.";
                }
            } else {
                $message[] = "Image size is too large. Max 5MB allowed.";
            }
        } else {
            $message[] = "Invalid image type. Only PNG, JPG, JPEG are allowed.";
        }
    } else {
        $message[] = "Image upload failed with error code: " . $p_image_error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin - Manage Products</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  
  <style>
body {
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding-top: 80px;
    background-color: #f4f4f4;
    color: #333;
}

.container {
    max-width: 900px;
    margin: 20px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.container h2 {
    text-align: center;
    color: #333;
    margin-bottom: 25px;
    font-size: 28px;
    padding-bottom: 10px;
    border-bottom: 2px solid #eee;
}

.message-container {
    margin-bottom: 20px;
    padding: 10px;
    width: 100%;
    box-sizing: border-box;
}

.message {
    padding: 12px 15px;
    margin-bottom: 10px;
    font-size: 15px;
    border-left: 5px solid;
    border-radius: 5px;
    opacity: 1;
    transition: opacity 0.5s ease-out;
}

.message.success {
    background-color: #e6ffed;
    color: #155724;
    border-left-color: #28a745;
}

.message.error {
    background-color: #ffe6e6;
    color: #721c24;
    border-left-color: #dc3545;
}

form {
    display: flex;
    flex-direction: column;
    gap: 15px;
    padding: 10px;
}

.form-row {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.box, .p_description, select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    box-sizing: border-box;
    outline: none;
    transition: border-color 0.3s ease;
}

.box:focus, .p_description:focus, select:focus {
    border-color: #007bff;
}

.p_description {
    resize: vertical;
    min-height: 100px;
}

#preview {
    text-align: center;
    margin-top: 10px;
}

.preview-img {
    max-width: 150px;
    height: auto;
    display: inline-block;
    border-radius: 5px;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
}

.homebtn, .btn {
  padding: 12px 18px;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  cursor: pointer;
  transition: background-color 0.3s ease, transform 0.2s ease;
  width: 100%;
  text-align: center;
  text-decoration: none;
  display: block;
}
.homebtn {
  background-color: #007bff;
}
.homebtn:hover {
  background-color: #0056b3;
  transform: translateY(-2px);
}
.btn {
  background-color: #28a745;
}
.btn:hover {
  background-color: #218838;
  transform: translateY(-2px);
}

.phome {
  text-align: center;
  font-weight: bold;
  margin: 10px 0;
  color: #555;
}

.display-product-table {
    margin-top: 40px;
    overflow-x: auto;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    background-color: #fff;
    padding: 15px;
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    min-width: 650px;
}

table th, table td {
    padding: 15px;
    border: 1px solid #eee;
    white-space: nowrap;
    vertical-align: middle;
}

table th {
    background-color: #e9e9e9;
    font-weight: bold;
    text-transform: uppercase;
    text-align: center;
    color: #555;
    font-size: 15px;
}

table tr:nth-child(even) {
    background-color: #f9f9f9;
}

table tr:hover {
    background-color: #f1f1f1;
    cursor: pointer;
}

table td img {
    max-width: 80px;
    height: auto;
    border-radius: 5px;
    display: block;
    margin: 0 auto;
}

.action-buttons {
    display: flex;
    flex-direction: row;
    gap: 8px;
    justify-content: center;
    align-items: center;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: background-color 0.3s ease, transform 0.2s ease;
    color: white;
    flex-shrink: 0;
}

.edit-btn {
  background-color: #ffc107;
  color: #333;
}

.edit-btn:hover {
  background-color: #e0a800;
  transform: translateY(-2px);
}

.delete-btn {
  background-color: #dc3545;
}

.delete-btn:hover {
  background-color: #c82333;
  transform: translateY(-2px);
}

@media (min-width: 600px) {
    .form-row {
        flex-direction: row;
    }
}

@media (max-width: 768px) {
    body {
        padding-top: 70px;
        padding-left: 10px;
        padding-right: 10px;
    }
    .container {
        margin: 10px auto;
        padding: 15px;
    }
    .container h2 {
        font-size: 24px;
        margin-bottom: 20px;
    }
    .message {
        font-size: 14px;
        padding: 10px 12px;
    }
}

@media (max-width: 599px) {
    body {
        padding-top: 60px;
    }
    table th, table td {
        padding: 10px;
        font-size: 14px;
    }
    .action-buttons {
        flex-direction: column;
        align-items: stretch;
    }
    .btn-action {
        width: 100%;
        text-align: center;
        justify-content: center;
    }
    table td img {
        max-width: 60px;
    }
}

  </style>
</head>
<body>
<div class="container">
  <?php if (!empty($message)) : ?>
    <div class="message-container" id="message-container">
      <?php foreach ($message as $msg) : ?>
        <?php $type = (stripos($msg, 'success') !== false) ? 'success' : 'error'; ?>
        <div class="message <?= $type ?>"><?= htmlspecialchars($msg) ?></div>
      <?php endforeach; ?>
    </div>
    <script>
      setTimeout(function() {
        const messageContainer = document.getElementById('message-container');
        if (messageContainer) {
          messageContainer.style.opacity = '0';
          setTimeout(() => {
            messageContainer.style.display = 'none';
          }, 500);
        }
      }, 3000);
    </script>
  <?php endif; ?>

  <h2>Add a New Product</h2> 

  <form action="" method="post" enctype="multipart/form-data">
    <input type="text" name="p_name" placeholder="Product Name" class="box" required>
    <input type="file" name="p_image" accept="image/png,image/jpg,image/jpeg" class="box" required id="upload_file" onchange="getImagePreview(event)">
    <div id="preview"></div>
    <div class="form-row">
      <input type="number" name="p_price" placeholder="Price (e.g., 100.00)" class="box" required min="0" step="0.01">
      <input type="number" name="d_price" placeholder="Discounted Price (Optional)" class="box" min="0" step="0.01">
    </div>
    <select name="p_category" class="box" required>
      <option value="" disabled selected>Select a Category</option>
      <option value="1">Electronics</option>
      <option value="2">Clothing</option>
      <option value="3">Health & Beauty</option>
      <option value="4">Jewelry</option>
      <option value="5">Toys & Games</option>
      <option value="6">Automotive</option>
      <option value="7">Daily Essentials</option>
    </select>
    <textarea placeholder="Product Description (max 255 characters)" required maxlength="255" class="p_description" name="p_description"></textarea>
    <input type="submit" value="Add the Product" name="add_product" class="btn">
    <p class="phome"><u>or</u></p>
    <a href="homepage.php" class="homebtn">Back to Home</a>
  </form>
</div>

<script>
  function getImagePreview(event) {
    var image = URL.createObjectURL(event.target.files[0]);
    var imagediv = document.getElementById('preview');
    imagediv.innerHTML = '';
    var newimg = document.createElement('img');
    newimg.src = image;
    newimg.classList.add('preview-img');
    imagediv.appendChild(newimg);
  }
</script>

<?php
$select_products = $connection->prepare("SELECT * FROM products WHERE userID = :userID ORDER BY id DESC");
$select_products->bindParam(":userID", $user_id);
$select_products->execute();

if ($select_products->rowCount() > 0) {
?>
<section class="display-product-table">
  <table border="1" cellpadding="10">
    <thead>
      <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Price</th>
        <th>Description</th>
        <th class="action">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $select_products->fetch(PDO::FETCH_ASSOC)) { ?>
      <tr>
        <td><img src="ProductImages/<?= htmlspecialchars($row['image']) ?>" alt="Product Image"></td>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td>R<?= number_format(htmlspecialchars($row['price']), 2) ?></td>
        <td><?= htmlspecialchars(substr($row['description'], 0, 70)) . (strlen($row['description']) > 70 ? '...' : '') ?></td>
       <td class="action-buttons">
          <a href="editProduct.php?id=<?= $row['id']; ?>" class="btn-action edit-btn">
            <i class="fas fa-edit"></i> Edit
          </a>
          <a href="admin.php?delete=<?= $row['id']; ?>" class="btn-action delete-btn" onclick="return confirm('Are you sure you want to delete this product?');">
            <i class="fas fa-trash"></i> Delete
          </a>
      </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</section>
<?php
} else {
  echo '<p style="text-align:center; margin-top: 20px; padding: 20px; background-color: #fff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); max-width: 600px; margin-left: auto; margin-right: auto;">No products added yet. Start by adding your first product above!</p>';
}
?>
</body>
</html