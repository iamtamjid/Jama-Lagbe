<?php
session_start(); // Start the session

include('server/connection.php'); // Database connection

if (isset($_POST['login_btn'])) {
    $email = $_POST['email'];
    $password = $_POST['password']; // Using plain-text password since you're not hashing it

    // Debugging lines removed for cleaner production code
    $stmt = $conn->prepare("SELECT user_id, user_name, user_email FROM users WHERE user_email=? AND user_password=? LIMIT 1");

    $stmt->bind_param('ss', $email, $password);

    if ($stmt->execute()) {
        $stmt->bind_result($user_id, $user_name, $user_email);
        $stmt->store_result();

        if ($stmt->num_rows == 1) { // If a matching user is found
            $stmt->fetch();

            // Save user information in session
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $user_name;
            $_SESSION['user_email'] = $user_email;
            $_SESSION['logged_in'] = true;

            header('Location: borrow.php?message=logged in successfully');
            exit();
        } else {
            // No matching user found
            header('Location: login.php?message=Invalid email or password');
            exit();
        }
    } else {
        // Query execution error
        header('Location: login.php?message=Error executing login query');
        exit();
    }
}
?>








<!-- Login  -->
<section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="font-weight-bold">Login</h2>
        <hr class="mx-auto">
    </div>
    <div class="mx-auto container">
        <form id="login-form" method="POST" action="login.php">
            <p style="color:red" class="text-center">
                <?php if (isset($_GET['message'])) { echo $_GET['message']; } ?>
            </p>
            <div class="form-group">
                <label>Email</label>
                <input type="text" class="form-control" id="login-email" name="email" placeholder="Email" required />
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" class="form-control" id="login-password" name="password" placeholder="Password" required />
            </div>

            <div class="form-group">
                <input type="submit" class="btn" id="login-btn" name="login_btn" value="Login" />
            </div>

            <div class="form-group">
                <a id="register-url" href="register.php" class="btn">Don't have an account? Register</a>
            </div>
        </form>
    </div>
</section>






