
<?php
include('server/connection.php');


$stmt = $conn->prepare("SELECT * FROM products");
$stmt->execute();
$products = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jama Lgabe?</title>
    <link rel="stylesheet" href="styles.css" >
    <!-- ### Link to Font Awesome for icons ### -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>


<body>

    <header>
        <div class="logo">
            <a href="borrow.php">
                <img src="Image/Logo Final-01.png" alt="Jama Lgabe?">
            </a>
        </div>
        <!-- --------------------- Navigation Bar ---------------- -->
        <nav>
            <ul>
                <li><a href="#"> Home</a> </li>
                <li><a href="#">Shop</a></li>
                <li><a href="#">Sell</a></li>
                <li><a class="active" href="borrow.php">Borrow</a></li>
                <li><a href="#">Donate</a></li>
                <li><a href="register.php">Register</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="#"><i class="fa fa-user" aria-hidden="true"></i> User</a></li>
                <li><a href="cart.php"><i class="fa fa-shopping-cart" aria-hidden="true"></i></a></li>
            </ul>
        </nav>
    </header>


    <section class="hero">
        <h2>Borrow Stylish Clothing from Our Community</h2>
        <p>Explore quality clothing available for borrowing. Find the perfect outfit for any occasion!</p>
    </section>



    <!-- Shop -->
    <div class="container">
        <h1>Borrow Clothing</h1>
        <div class="product-list">
          <?php while($row = $products->fetch_assoc()) { ?>
            <div class="product-card">
                <img src="Image/<?php echo htmlspecialchars($row["product_image_url"]); ?>" alt="Product Image"/>
                <div class="product-details">
                    <h3><?php echo htmlspecialchars($row['product_name']); ?></h3>
                    <div class="star">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                    </div>
                    <p>Size: <?php echo htmlspecialchars($row['size']); ?></p>
                    <p>Condition: <?php echo htmlspecialchars($row['product_condition']); ?></p>
                    <p>Price: <?php echo htmlspecialchars($row['product_price']); ?></p>
                    <a href="single_product.php?product_id=<?php echo $row['product_id'];?>" class="borrow-button">Borrow Now</a>
                    </div>
                </div>
            <?php } ?>
        </div>
       
        <nav aria-label="Page navigation">
            <ul class="pagination mt-5">
            <li class="page-item"><a class="page-link" href="#">Previous</a></li>
            <li class="page-item"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#">Next</a></li>
            </ul>

    </div>


</body>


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


</html>
