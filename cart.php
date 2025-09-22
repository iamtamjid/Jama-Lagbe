<?php
session_start();
$conn = new mysqli("localhost", "root","","jama_lagbe");

// Initialize the cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle adding to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $requested_quantity = $_POST['product_quantity'];

    // Query to get the available quantity
    $result = $conn->query("SELECT availability FROM products WHERE product_id = $product_id");
    $product = $result->fetch_assoc();

    if ($product) {
        $available_quantity = $product['availability'];
        $current_quantity_in_cart = isset($_SESSION['cart'][$product_id]) ? $_SESSION['cart'][$product_id]['product_quantity'] : 0;
        $total_requested_quantity = $current_quantity_in_cart + $requested_quantity;

        // Check if the total requested quantity is within available stock
        if ($total_requested_quantity <= $available_quantity) {
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['product_quantity'] += $requested_quantity;
            } else {
                $product_array = array(
                    'product_id' => $product_id,
                    'product_name' => $_POST['product_name'],
                    'product_price' => $_POST['product_price'],
                    'product_image' => $_POST['product_image_url'],
                    'product_quantity' => $requested_quantity
                );
                $_SESSION['cart'][$product_id] = $product_array;
            }

            header("Location: cart.php");
            exit();
        } else {
            echo "<script>alert('Requested quantity exceeds available stock.');</script>";
        }
    }
}

// Handle removing from cart
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

// Handle quantity update
if (isset($_POST['update_quantity'])) {
    $id = $_POST['product_id'];
    $new_quantity = $_POST['product_quantity'];

    // Check availability before updating
    $result = $conn->query("SELECT availability FROM products WHERE product_id = $id");
    $product = $result->fetch_assoc();

    if ($product) {
        $available_quantity = $product['availability'];

        if ($new_quantity <= $available_quantity) {
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['product_quantity'] = $new_quantity;
            }
        } else {
            echo "<script>alert('Updated quantity exceeds available stock.');</script>";
        }
    }

    header("Location: cart.php");
    exit();
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jama Lgabe?</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <header>
        <div class="logo">
            <a href="/">
                <img src="Image/Logo Final-01.png" alt="Jama Lgabe?">
            </a>
        </div>
        <nav>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">Shop</a></li>
                <li><a href="#">Sell</a></li>
                <li><a href="borrow.php">Borrow</a></li>
                <li><a href="#">Donate</a></li>
                <li><a href="#"><i class="fa fa-user" aria-hidden="true"></i> User</a></li>
                <li><a class="active" href="cart.php"><i class="fa fa-shopping-cart" aria-hidden="true"></i></a></li>
            </ul>
        </nav>
    </header>

    <!-- Cart -->
    <section class="cart container my-5 py-5">
        <div class="container mt-5">
            <h2 class="font-weight-bold">Your Cart</h2>
            <hr>
        </div>

        <table class="mt-5 pt-5">
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>

            <?php
            if (!empty($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $key => $value) { ?>
                    <tr>
                        <td>
                            <div class="product-info">
                                <img src="Image/<?php echo $value['product_image']; ?>">
                                <div>
                                    <p><?php echo $value['product_name']; ?></p>
                                    <small><span>$</span><?php echo number_format((float)$value['product_price'], 2); ?></small>
                                    <br>
                                    <a class="remove-btn" href="?remove=<?php echo $key; ?>">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                            <form method="post" action="">
                                <input type="hidden" name="product_id" value="<?php echo $key; ?>" />
                                <input type="number" name="product_quantity" value="<?php echo (int)$value['product_quantity']; ?>" min="1" />
                                <button type="submit" name="update_quantity" class="edit-btn">Update</button>
                            </form>
                        </td>
                        <td>
                            <span>$</span>
                            <span class="product-price">
                                <?php 
                                $price = isset($value['product_price']) ? (float)$value['product_price'] : 0.0;
                                $quantity = isset($value['product_quantity']) ? (int)$value['product_quantity'] : 0;
                                echo number_format($price * $quantity, 2); 
                                ?>
                            </span>
                        </td>
                    </tr>
            <?php
                }
            } else { ?>
                <tr>
                    <td colspan="3">Your cart is empty.</td>
                </tr>
            <?php } ?>
        </table>

        <div class="cart-total">
            <table>
                <tr>
                    <td>Subtotal</td>
                    <td>
                        $<?php
                        $subtotal = 0;
                        foreach ($_SESSION['cart'] as $item) {
                            $subtotal += (float)$item['product_price'] * (int)$item['product_quantity'];
                        }
                        echo number_format($subtotal, 2);
                        ?>
                    </td>
                </tr>
                <tr>
                    <td>Total</td>
                    <td>$<?php echo number_format($subtotal, 2); ?></td>
                </tr>
            </table>
        </div>

        <div class="checkout-container">
            <form method="POST" action="checkout.php">
                <input type="submit" class="btn checkout-btn" value="Checkout" name="Checkout">
            </form>
        </div>

    </section>

    <footer>
        <div class="footer-content">
            <p>&copy; 2024 Jama Lgabe? - Borrow Clothing, Share Style</p>
            <ul class="footer-links">
                <li><a href="about.html">About Us</a></li>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms of Service</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </div>
    </footer>
</body>
</html>
