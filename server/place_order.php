<?php
session_start();
include('connection.php');

if (isset($_POST['place_order'])) {
    // Retrieve user input
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $address = $_POST['address'];
    
    // Ensure session values are set
    if (!isset($_SESSION['total'])) {
        die("Error: Total order cost not set.");
    }
    if (!isset($_SESSION['user_id'])) {
        die("Error: User not logged in.");
    }

    $order_cost = $_SESSION['total'];
    $order_status = "on_hold";
    $order_date = date('Y-m-d H:i:s');
    $user_id = $_SESSION['user_id']; // Assuming user ID is stored in the session

    // Prepare SQL query
    $stmt = $conn->prepare(
        "INSERT INTO orders (order_cost, order_status, user_id, user_phone, user_city, user_address, order_date)
         VALUES (?, ?, ?, ?, ?, ?, ?);"
    );

    // Check for errors in SQL preparation
    if (!$stmt) {
        die("Error preparing SQL statement: " . $conn->error);
    }

    // Bind parameters and execute
    $stmt->bind_param('isiisss', $order_cost, $order_status, $user_id, $phone, $city, $address, $order_date);

    if ($stmt->execute()) {
        // Get the inserted order ID
        $order_id = $stmt->insert_id;
        echo "Order placed successfully! Order ID: " . $order_id;
    } else {
        // Handle errors
        echo "Error placing order: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
    $conn->close();
}
?>
