<?php
session_start();

// Check if the cart exists and has items
if (empty($_SESSION['cart'])) {
    // Redirect to cart if it's empty
    header('Location: cart.php');
    exit();
}

// Calculate the total amount from the cart
$total_amount = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_amount += $item['product_price'] * $item['product_quantity'];
    }
}

// Store total amount in the session
$_SESSION['total'] = $total_amount;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Form</title>
    <link rel="stylesheet" href="styles.css"> <!-- Ensure the correct path to your CSS file -->
</head>
<body>
    <!-- Checkout Section -->
    <section class="my-5 py-5">
        <div class="container text-center mt-3 pt-5">
            <h2 class="font-weight-bold">Checkout</h2>
            <hr class="mx-auto">
        </div>
        <div class="mx-auto container">
            <form id="checkout-form" method="POST" action="server/place_order.php">
                <!-- Small Elements -->
                <div class="form-group checkout-small-element">
                    <label for="checkout-name">Name</label>
                    <input type="text" class="form-control" id="checkout-name" name="name" placeholder="Name" required>
                </div>

                <div class="form-group checkout-small-element">
                    <label for="checkout-email">Email</label>
                    <input type="email" class="form-control" id="checkout-email" name="email" placeholder="Email" required>
                </div>

                <div class="form-group checkout-small-element">
                    <label for="checkout-phone">Phone</label>
                    <input type="tel" class="form-control" id="checkout-phone" name="phone" placeholder="Phone" required>
                </div>

                <div class="form-group checkout-small-element">
                    <label for="checkout-city">City</label>
                    <input type="text" class="form-control" id="checkout-city" name="city" placeholder="City" required>
                </div>

                <!-- Large Element -->
                <div class="form-group checkout-large-element">
                    <label for="checkout-address">Address</label>
                    <input type="text" class="form-control" id="checkout-address" name="address" placeholder="Address" required>
                </div>

                <!-- Button -->
                <div class="form-group checkout-btn-container">
                    <p>Total Amount: $<?php echo number_format($total_amount, 2); ?></p>
                    <input type="submit" class="btn" id="checkout-btn" name="place_order" value="Place Order">
                </div>
            </form>
        </div>
    </section>
</body>
</html>
