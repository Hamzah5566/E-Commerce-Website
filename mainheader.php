 <?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($connection)) {
    include('config.php'); 
}


$user = $_SESSION['UserID'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="images/sslogo.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <title>SellitZA</title>
    <link rel="stylesheet" href="genericheader.css">
    <link rel="stylesheet" href="footer.css">
    <link rel="stylesheet" href="homepage.css">
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-NCNL8M6RNM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-NCNL8M6RNM');
</script>
</head>
<body>

<style>


        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background-color: #f8f8f8;
            border-bottom: 1px solid #eee;
        }

        .logo h1 {
            font-size: 2em;
            margin: 0;
        }

        .rainbow-text .sell { color: green; }
        .rainbow-text .e { color: yellow; }
        .rainbow-text .l1 { color: black; }
        .rainbow-text .l2 { color: blue; }
        .rainbow-text .i { color: red; }
        .rainbow-text .t { color: white; background-color: black; padding: 2px 4px; border-radius: 4px;}
        .rainbow-text .z { color: blue; }
        .rainbow-text .a { color: green; }

        .login-cart {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .login-cart button {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .login {
            background-color: #007bff;
            color: white;
        }

        .signup {
            background-color: #28a745;
            color: white;
        }

        .cart {
            background-color: #f0f0f0;
            color: #333;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .cart i {
            font-size: 1.2em;
        }

        .user-pic img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            object-fit: cover;
        }

        .sub-menu-wrap {
            position: absolute;
            top: 100px; 
            right: 20px;
            width: 250px;
            max-height: 0px;
            overflow: hidden;
            transition: max-height 0.5s;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
            overflow-y: scroll
        }

        .sub-menu-wrap.open-menu {
            max-height: 400px; /* Adjust to fit content */
        }

        .sub-menu {
            padding: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .user-info img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }

        .user-info h3 {
            margin: 0;
            font-size: 1.1em;
        }

        .sub-menu hr {
            border: 0;
            height: 1px;
            background: #f0f0f0;
            margin: 15px 0;
        }

        .sub-menu-link {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #555;
            margin-bottom: 15px;
            transition: color 0.3s;
        }

        .sub-menu-link:last-child {
            margin-bottom: 0;
        }

        .sub-menu-link img {
            width: 50px;
            height: 50px;
            margin-right: 10px;
            border-radius: 50%;
            object-fit: cover;
        }

        .sub-menu-link p {
            flex-grow: 1;
            margin: 0;
        }

        .sub-menu-link span {
            font-weight: bold;
            color: #999;
        }

        .sub-menu-link:hover p {
            color: #007bff;
        }

</style>

<header>
    <div class="logo">
    <h1 class="rainbow-text">
        <span style="color: green;">S</span>
        <span style="color: yellow;">e</span>
        <span style="color: black;">l</span>
        <span style="color: blue;">l</span>
        <span style="color: red;">i</span>
        <span style="color: white; background-color: black; padding: 2px 4px;">t</span>
        <span style="color: blue;">Z</span>
        <span style="color: green;">A</span>
    </h1>
</div>
    </div>

   
    
    <div class="login-cart">
        <?php if (!$user): ?>
            <button class="login" onclick="document.location='login.php'">Sign Up</button>
        <?php endif; ?>
        <button class="signup" onclick="document.location='admin.php'">Sell Now</button>

        <button class="cart" onclick="location.href='cart.php'">
            <i class="bi bi-cart"></i>
            <?php
                $row_count = 0;
                if ($user && isset($connection)) {
                    $stmt = $connection->prepare("SELECT * FROM cart WHERE userID = :userID");
                    $stmt->bindParam(':userID', $user, PDO::PARAM_INT);
                    $stmt->execute();
                    $row_count = $stmt->rowCount();
                }
            ?>
            <span>cart <?php echo $row_count; ?></span>
        </button>

        <div class="user-pic">
            <?php if (!empty($_SESSION['image'])): ?>
                <img src="ProfilePictures/<?php echo htmlspecialchars($_SESSION['image']); ?>" alt="Profile Picture" onclick="toggleMenu()">
            <?php else: ?>
                <img src="images/MAINuser.jpg" alt="Profile Picture" onclick="toggleMenu()">
            <?php endif; ?>
        </div>

        <div class="sub-menu-wrap" id="subMenu">
            <div class="sub-menu">  
                <div class="user-info">
                    <?php if (!empty($_SESSION['image'])): ?>
                        <img src="ProfilePictures/<?php echo htmlspecialchars($_SESSION['image']); ?>" alt="Profile Picture">
                    <?php else: ?>
                        <img src="images/MAINuser.jpg" alt="Profile Picture">
                    <?php endif; ?>
                    <h3><?php echo isset($_SESSION['Name']) ? htmlspecialchars($_SESSION['Name']) : "Guest"; ?></h3>
                </div>
                <hr>
                
                <a href="editProfile.php" class="sub-menu-link">
                    <img src="images/edit.jpg">
                    <p>Edit Profile</p>
                    <span>></span>
                </a>

                <a href="admin.php" class="sub-menu-link">
                    <img src="images/sellnow.png">
                    <p>Sell/Manage Products</p>
                    <span>></span>
                </a>

                <a href="mySales.php" class="sub-menu-link">
                    <img src="images/sales logo.webp">
                    <p>My Sales</p>
                    <span>></span>
                </a>

                <a href="myOrders.php" class="sub-menu-link">
                    <img src="images/ORDERS LOGO.png">
                    <p>My Orders</p>
                    <span>></span>
                </a>
                <a href="sellersMessages.php" class="sub-menu-link">
                    <img src="images/ORDERS LOGO.png">
                    <p> My Messages</p>
                    <span>></span>
                </a>

               

                <a href="FAQ.html" class="sub-menu-link">
                    <img src="images/support.jpg">
                    <p>Help & Support</p>
                    <span>></span>
                </a>

                <a href="logout.php" class="sub-menu-link">
                    <img src="images/logout.png">
                    <p>Logout</p>
                    <span>></span>
                </a>

               
            </div>
        </div>
</header>

<script>
    let subMenu = document.getElementById("subMenu");

    function toggleMenu() {
        subMenu.classList.toggle("open-menu");
    }

    
    window.addEventListener('click', function(event) {
        const userPic = document.querySelector('.user-pic img');
        if (!subMenu.contains(event.target) && !userPic.contains(event.target)) {
            subMenu.classList.remove('open-menu');
        }
    });
</script>


</body>
</html>