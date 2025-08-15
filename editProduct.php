 <?php
session_start();

if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['UserID'];
include("config.php");

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    $select_product = $connection->prepare("SELECT * FROM products WHERE id = :id AND userID = :userID");
    $select_product->bindParam(":id", $product_id);
    $select_product->bindParam(":userID", $user_id);
    $select_product->execute();

    $product = $select_product->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        header("Location: admin.php");
        exit();
    }
} else {
    header("Location: admin.php");
    exit();
}

$message = [];

if (isset($_POST['edit_product'])) {
    $p_name = $_POST['p_name'];
    $p_price = $_POST['p_price'];
    $d_price = $_POST['d_price'];
    $p_category = $_POST['p_category'];
    $p_description = $_POST['p_description'];
    $p_image = $_FILES['p_image']['name'];
    $p_image_tmp_name = $_FILES['p_image']['tmp_name'];
    $p_image_folder = 'ProductImages/' . $p_image;

    $update_query = $connection->prepare("
        UPDATE products SET
        title = :title,
        price = :price,
        discounted_price = :discounted_price,
        description = :description,
        categoryID = :categoryID
        WHERE id = :id AND userID = :userID
    ");

    $update_query->bindParam(":id", $product_id);
    $update_query->bindParam(":userID", $user_id);
    $update_query->bindParam(":title", $p_name);
    $update_query->bindParam(":price", $p_price);
    $update_query->bindParam(":discounted_price", $d_price);
    $update_query->bindParam(":description", $p_description);
    $update_query->bindParam(":categoryID", $p_category);

    if ($update_query->execute()) {
        $message[] = "Product details updated successfully.";

        if ($p_image) {
            if (move_uploaded_file($p_image_tmp_name, $p_image_folder)) {
                if (file_exists('ProductImages/' . $product['image'])) {
                    unlink('ProductImages/' . $product['image']);
                }

                $update_image_query = $connection->prepare("UPDATE products SET image = :image WHERE id = :id");
                $update_image_query->bindParam(":image", $p_image);
                $update_image_query->bindParam(":id", $product_id);
                $update_image_query->execute();
            } else {
                $message[] = "Failed to upload new image.";
            }
        }

        // ✅ Redirect to avoid form resubmission
        header("Location: editProduct.php?id=" . $product_id);
        exit();
    } else {
        $message[] = "Failed to update product.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Edit Product</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="admin.css">
  <style>
    .message-container {
      margin-bottom: 20px;
      padding: 10px;
    }
    .message {
      padding: 10px;
      margin-bottom: 10px;
      font-family: Arial, sans-serif;
      border-left: 5px solid;
      border-radius: 5px;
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
    .homebtn, .btn {
      padding: 12px 18px;
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      width: 100%;
    }
    .homebtn {
      background-color: rgb(23, 23, 95);
    }
    .homebtn:hover {
      background-color: rgb(23, 23, 95);
    }
    .btn {
      background-color: rgb(17, 131, 17);
    }
    .btn:hover {
      background-color: rgb(49, 198, 49);
    }
    .phome {
      text-align: center;
      font-weight: bold;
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
          messageContainer.style.display = 'none';
        }
      }, 1000);
    </script>
  <?php endif; ?>

  <form action="" method="post" enctype="multipart/form-data">
    <h3>Edit Product</h3>
    <input type="text" name="p_name" value="<?= htmlspecialchars($product['title']) ?>" placeholder="Product Name" class="box" required>
    <input type="file" name="p_image" accept="image/png,image/jpg,image/jpeg" class="box" id="upload_file" onchange="getImagePreview(event)">
    <div id="preview">
      <?php if ($product['image']) : ?>
        <img src="ProductImages/<?= htmlspecialchars($product['image']) ?>" height="100" alt="Product Image" />
      <?php endif; ?>
    </div>
    <div class="form-row">
      <input type="number" name="p_price" value="<?= htmlspecialchars($product['price']) ?>" placeholder="Price" class="box" required min="0">
      <input type="number" name="d_price" value="<?= htmlspecialchars($product['discounted_price']) ?>" placeholder="Discounted Price (Optional)" class="box" min="0">
    </div>
    <select name="p_category" class="box" required>
      <option value="" disabled>Select a Category</option>
      <option value="1" <?= ($product['categoryID'] == 1) ? 'selected' : '' ?>>Electronics</option>
      <option value="2" <?= ($product['categoryID'] == 2) ? 'selected' : '' ?>>Clothing</option>
      <option value="3" <?= ($product['categoryID'] == 3) ? 'selected' : '' ?>>Health & Beauty</option>
      <option value="4" <?= ($product['categoryID'] == 4) ? 'selected' : '' ?>>Jewelry</option>
      <option value="5" <?= ($product['categoryID'] == 5) ? 'selected' : '' ?>>Toys & Games</option>
      <option value="6" <?= ($product['categoryID'] == 6) ? 'selected' : '' ?>>Automotive</option>
      <option value="7" <?= ($product['categoryID'] == 7) ? 'selected' : '' ?>>Daily Essentials</option>
    </select>
    <textarea placeholder="Product Description" required maxlength="255" class="p_description" name="p_description"><?= htmlspecialchars($product['description']) ?></textarea>
    <input type="submit" value="Update Product" name="edit_product" class="btn">
    <p class="phome"><u>or</u></p>
    <a href="admin.php"><input type="button" value="Back " class="homebtn"></a>
  </form>
</div>

<script>
  function getImagePreview(event) {
    var image = URL.createObjectURL(event.target.files[0]);
    var imagediv = document.getElementById('preview');
    var newimg = document.createElement('img');
    imagediv.innerHTML = '';
    newimg.src = image;
    newimg.classList.add('preview-img');
    imagediv.appendChild(newimg);
  }
</script>
</body>
</html>