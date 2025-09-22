<?php
// Database connection
include('server/connection.php');


// Get product ID from the URL
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];


    // Fetch product details from the database
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();


    // If product not found, redirect to the home page
    if (!$product) {
        header('Location: index.php');
        exit();
    }
} else {
    header('Location: borrow.php'); // Redirect if no product ID is provided
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['product_name']); ?> - Jama Lgabe?</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>


    <!-- Header -->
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
                <li><a href="borrow.php" class="active">Borrow</a></li>
                <li><a href="#">Donate</a></li>
                <li><a href="#"><i class="fa fa-user"></i> User</a></li>
                <li><a href="cart.php"><i class="fa fa-shopping-cart"></i></a></li>
            </ul>
        </nav>
    </header>


    <!-- Single Product Section -->
    <div class="container single-product my-5 pt-5">
        <form method="POST" action="cart.php">
            <input type="hidden" name="product_image_url" value="<?php echo htmlspecialchars($product['product_image_url']); ?>"/>
            <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['product_id']); ?>"/>
            <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['product_name']); ?>"/>
            <input type="hidden" name="product_price" value="<?php echo htmlspecialchars($product['product_price']); ?>"/>




                <div class="product-image">
                    <img src="Image/<?php echo ($product['product_image_url']); ?>"
                        alt="<?php echo ($product['product_name']); ?>">
                </div>
                <div class="product-details">
                    <h1><?php echo htmlspecialchars($product['product_name']); ?></h1>
                    <div class="rating">
                        <span class="stars">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-half-o"></i>
                        </span>
                        <span class="reviews">(120 reviews)</span> <!-- You can adjust the review count -->
                    </div>
                    <p class="price">BDT <?php echo ($product['product_price']); ?></p>
                    <p class="size">Size: <?php echo ($product['size']); ?></p>
                    <p class="condition">Condition: <?php echo ($product['product_condition']); ?></p>
                    <p class="description"><?php echo nl2br(($product['description'])); ?></p>
                    <input type="hidden" name="product_id" value="<?php echo ($product['product_id']); ?>">
                    <input type="number" name="product_quantity" value="1"/>
                    <button type="submit" class="borrow-now-button">Borrow Now</button>
        </form>
    </div>


    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Jama Lgabe? - Borrow Clothing, Share Style</p>
        <a href="about.html">About Us</a> |
        <a href="#">Privacy Policy</a> |
        <a href="#">Terms of Service</a> |
        <a href="#">Contact</a>
    </footer>


</body>
</html>
