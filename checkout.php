 <?php
session_start();
include('config.php');


if (isset($_SESSION['UserID'])) {
    $user = $_SESSION['UserID'];
} else {
    $user = null;
}

if ($user === null) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstName = $_POST['name'];
    $lastName = $_POST['Surname'];
    $email = $_POST['Email'];
    $contactNumber = $_POST['Number'];
    $address = $_POST['address'];
    $street = $_POST['display-street-address'];
    $suburb = $_POST['display-suburb'];
    $city = $_POST['display-city'];
    $province = $_POST['display-province'];
    $country = $_POST['display-country'];
    $postalCode = $_POST['display-postal_code'];
    $apartment = $_POST['Apartment'] ?? '';
    $paymentMethod = $_POST['method'];

  
    $checkoutID = uniqid('chk_');

   
    $cartQuery = "SELECT * FROM cart WHERE UserID = :user";
    $stmtCart = $connection->prepare($cartQuery);
    $stmtCart->bindParam(':user', $user);
    $stmtCart->execute();

    if ($stmtCart->rowCount() > 0) {
        while ($cartItem = $stmtCart->fetch(PDO::FETCH_ASSOC)) {
            $productID = $cartItem['ProductID'];

          
            $productQuery = "SELECT id, title, price, userID FROM products WHERE id = :productID";
            $stmtProduct = $connection->prepare($productQuery);
            $stmtProduct->bindParam(':productID', $productID);
            $stmtProduct->execute();

            if ($stmtProduct->rowCount() > 0) {
                $product = $stmtProduct->fetch(PDO::FETCH_ASSOC);
                $price = $product['price'];
                $sellerID = $product['userID'];
                $productName = $product['title'];


                $insertOrder = "INSERT INTO orders 
                                (ProductID, ProductName, SellerID, BuyerID, TotalAmount, PaymentMethod, OrderDate, 
                                FullAddress, Street, Suburb, City, Province, Country, PostalCode, Apartment, 
                                CheckoutID, FirstName, LastName, Email, ContactNumber)
                                VALUES 
                                (:productID, :productName, :sellerID, :buyerID, :totalAmount, :paymentMethod, NOW(), 
                                :address, :street, :suburb, :city, :province, :country, :postalCode, :apartment, 
                                :checkoutID, :firstName, :lastName, :email, :contactNumber)";

                
            $stmtOrder = $connection->prepare($insertOrder);
            $stmtOrder->bindParam(':productID', $productID);
            $stmtOrder->bindParam(':sellerID', $sellerID);
            $stmtOrder->bindParam(':buyerID', $user);
            $stmtOrder->bindParam(':totalAmount', $price);
            $stmtOrder->bindParam(':paymentMethod', $paymentMethod);
            $stmtOrder->bindParam(':address', $address);
            $stmtOrder->bindParam(':street', $street);  
            $stmtOrder->bindParam(':suburb', $suburb);
            $stmtOrder->bindParam(':city', $city);
            $stmtOrder->bindParam(':province', $province);
            $stmtOrder->bindParam(':country', $country);
            $stmtOrder->bindParam(':postalCode', $postalCode);
            $stmtOrder->bindParam(':apartment', $apartment);
            $stmtOrder->bindParam(':checkoutID', $checkoutID);
            $stmtOrder->bindParam(':firstName', $firstName);
            $stmtOrder->bindParam(':lastName', $lastName);
            $stmtOrder->bindParam(':email', $email);
            $stmtOrder->bindParam(':contactNumber', $contactNumber);
            $stmtOrder->bindParam(':productName', $productName);

            
            if ($stmtOrder->execute()) {
              
                $deleteCartItem = "DELETE FROM cart WHERE ProductID = :productID AND UserID = :user";
                $stmtDelete = $connection->prepare($deleteCartItem);
                $stmtDelete->bindParam(':productID', $productID);
                $stmtDelete->bindParam(':user', $user);
                $stmtDelete->execute();
            } else {
                echo "Failed to place order for product ID $productID: " . $stmtOrder->errorInfo()[2];
            }
            
            } else {
                echo "Product not found for ID: $productID<br>";
            }
        }

        echo '<div class="order-message-container">
        <div class="message container">
            <h3>Thank you for shopping</h3>
            <h3>Your Order Number :<b>' . $checkoutID . '</b></h3>

           

            <div class="cutomer-Details">
                <p>Your Name :<span>' . $firstName . '</span></p>
                <p>Your Surname :<span>' . $lastName . '</span></p>
                <p>Your number :<span>' . $contactNumber . '</span></p>
                <p>Your Email :<span>' . $email . '</span></p>
                <p>Your Address:<span>' . $street . ', ' . $suburb . ', ' . $city . ', ' . $country . ', ' . $postalCode . '</span></p>
                <p>Your Payment Method :<span>' . $paymentMethod . '</span></p>
                <p>(*Pay when product arrives*) :<span></span></p>
                <div>
                    <a href="homepage.php" class="btn">Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>';

    } else {
        echo "<div class='alert alert-warning text-center'>Your cart is empty.</div>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="checkout.css">

    <script src="confidential" async defer></script>
</head>
<body>
    <?php include('mainheader.php'); ?>

    <div class="container my-5">
        <section class="checkout-form">
            <form action="" method="post">
                <div class="row g-3">
                    <h1>Checkout Form</h1>
                  <div class="alert alert-warning mt-3" role="alert">
                    <strong>Note:</strong> Please ensure that you have confirmed the meetup location or shipping details  with the seller before placing your order.
                  </div>

                    <div class="col-md-6">
                        <input type="text" class="form-control" placeholder="First Name" name="name" required>
                    </div>

                    <div class="col-md-6">
                        <input type="text" class="form-control" placeholder="Last Name" name="Surname" required>
                    </div>

                    <div class="col-md-6">
                        <input type="email" class="form-control" placeholder="Email" name="Email" required>
                    </div>

                    <div class="col-md-6">
                        <input type="numeric" class="form-control" placeholder="Contact Number" name="Number" required>
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label">Enter Address:</label>
                        <input id="address" type="text" class="form-control" name="address" placeholder="Enter your address (Powered By Google)" required>
                    </div>

            
                    <input type="hidden" id="country" name="country">
                    <input type="hidden" id="province" name="province">
                    <input type="hidden" id="city" name="city">
                    <input type="hidden" id="suburb" name="suburb">
                    <input type="hidden" id="postal_code" name="postal_code">

                    <div class="col-md-6">
                        <label class="form-label">Street</label>
                        <input type="text" id="display-street-address" name="display-street-address" class="form-control" >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Country:</label>
                        <input type="text" id="display-country" name="display-country" class="form-control" >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Province:</label>
                        <input type="text" id="display-province" name="display-province" class="form-control" >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">City:</label>
                        <input type="text" id="display-city" name="display-city" class="form-control" >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Suburb:</label>
                        <input type="text" id="display-suburb" name="display-suburb" class="form-control" >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Apartment:</label>
                        <input type="text" id="Apartment" name="Apartment" class="form-control" placeholder="Apartment Name and Unit no.">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Postal Code:</label>
                        <input type="text" id="display-postal_code" name="display-postal_code" class="form-control" >
                    </div>

                    <div class="col-md-12">
                    <label for="method" class="form-label">Payment Method</label>
                        <select name="method" class="form-select" required>
                            <option value="cash on delivery">Cash on Delivery</option>
                            <option value="card">Credit/Debit Card</option>
                        </select>
                    </div>

                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-primary mt-3">Checkout</button>
                    </div>
                </div>
            </form>
        </section>
    </div>

    <script>
        function initAutocomplete() {
            const input = document.getElementById('address');
            const autocomplete = new google.maps.places.Autocomplete(input, {
                types: ['address'],
                componentRestrictions: { country: "za" }
            });

            autocomplete.addListener('place_changed', function() {
                const place = autocomplete.getPlace();

                if (!place.geometry) {
                    console.log("Place has no geometry");
                    return;
                }

                const formattedAddress = place.formatted_address;
                let streetAddress = '';
                let country = '';
                let province = '';
                let city = '';
                let suburb = '';
                let postalCode = '';

                for (let i = 0; i < place.address_components.length; i++) {
                    const component = place.address_components[i];

                    if (component.types.includes("street_number")) {
                        streetAddress = component.long_name;
                    }
                    if (component.types.includes("route")) {
                        streetAddress += " " + component.long_name;
                    }

                    if (component.types.includes("country")) {
                        country = component.long_name;
                    }
                    if (component.types.includes("administrative_area_level_1")) {
                        province = component.long_name;
                    }
                    if (component.types.includes("locality")) {
                        city = component.long_name;
                    }
                    if (component.types.includes("sublocality_level_1") || component.types.includes("neighborhood")) {
                        suburb = component.long_name;
                    }
                    if (component.types.includes("postal_code")) {
                        postalCode = component.long_name;
                    }
                }

                document.getElementById('display-street-address').value = streetAddress;
                document.getElementById('display-country').value = country;
                document.getElementById('display-province').value = province;
                document.getElementById('display-city').value = city;
                document.getElementById('display-suburb').value = suburb;
                document.getElementById('display-postal_code').value = postalCode;

                document.getElementById('address').value = formattedAddress;
            });
        }

        window.onload = function () {
            initAutocomplete();
        };
    </script>

</body>
</html>
