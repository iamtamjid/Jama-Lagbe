<?php

session_start();
include('server/connection.php');

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    // If passwords don't match
    if ($password !== $confirmPassword) {
        header('Location: register.php?error=Passwords don\'t match');
        exit();
    }

    // If no errors, proceed
    else {
        // Check whether a user with this email exists
        $stmt1 = $conn->prepare("SELECT count(*) FROM users WHERE user_email=?");
        $stmt1->bind_param('s', $email);
        $stmt1->execute();
        $stmt1->bind_result($num_rows);
        $stmt1->fetch();
        $stmt1->close();

        // If a user is already registered with the email
        if ($num_rows != 0) {
            header('Location: register.php?error=User with this email already exists');
            exit();
        }

        // If no user registered with the email
        else {
            // Create a new user
            $stmt = $conn->prepare("INSERT INTO users (user_name, user_email, user_password) VALUES (?, ?, ?)");
            $stmt->bind_param('sss', $name, $email, $password);

            // If account was created successfully
            if ($stmt->execute()) {
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $name;
                $_SESSION['logged_in'] = true;
                header('Location: borrow.php?register=You registered successfully');
                exit();
            } else {
                header('Location: register.php?error=Could not create an account at the moment');
                exit();
            }
        }
    }
}
?>









<!-- Register  -->
<section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="form-weight-bold">Register</h2>
        <hr class="mx-auto">
    </div>
    <div class="mx-auto container">
        <form id="register-form" method="POST" action="register.php">
        <p style="color : red;"><?php if (isset($_GET['error'])){ echo $_GET['error'];} ?></p>
            <div class="form-group">
                <label>Name</label>
                <input type="text" class="form-control" id="register-name" name="name" placeholder="Name" required/>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="text" class="form-control" id="register-email" name="email" placeholder="Email" required/>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="text" class="form-control" id="register-password" name="password" placeholder="password" required/>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="text" class="form-control" id="register-confirm-password" name="confirmPassword" placeholder="Confirm Password" required/>
            </div>

            <div class="form-group">
                <input type="submit" class="btn" id="register-btn" name="register" value="Register"/>
            </div>

            <div class="form-group">
                <a id="login-url" href="login.php" class=""btn"> Do you have an accounr? Login </a> </a>
            </div>

        </ form>
    </div> 
</section>



