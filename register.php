<?php
include 'db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone_no = $_POST['phone_no'];
    $role = "Runner";
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password != $confirm_password) {
        $message = "Password and confirm password do not match.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (full_name, email, password, phone_no, role)
                VALUES ('$full_name', '$email', '$hashed_password', '$phone_no', '$role')";

        if (mysqli_query($conn, $sql)) {
            $message = "Registration successful. You can now login.";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register | FastDelivery </title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>

<body class="register-page">

    <header class="top-header">
        <div class="brand">FastDelivery</div>

        <nav>
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
            <a href="register.php" class="active">Register</a>
            <a href="dashboard.php">Dashboard</a>
        </nav>
    </header>

    <section class="register-section">
        <div class="register-card">
            <h2>Join the Fleet</h2>
            <p class="subtitle">Create an account to start managing deliveries.</p>

            <?php if ($message != "") { ?>
                <p class="message"><?php echo $message; ?></p>
            <?php } ?>

            <form method="POST" action="" onsubmit="return validateRegisterForm()">

                <label>Full Name</label>
                <div class="input-box">
                    <span>👤</span>
                    <input type="text" name="full_name" id="full_name" placeholder="John Doe">
                </div>

                <label>Email Address</label>
                <div class="input-box">
                    <span>✉️</span>
                    <input type="email" name="email" id="email" placeholder="john@example.com">
                </div>

                <label>Phone Number</label>
                <div class="input-box">
                    <span>📱</span>
                    <input type="text" name="phone_no" id="phone_no" placeholder="0123456789">
                </div>

                <div class="role-note">
                    <span>🛵</span>
                    <p>This account will be registered as <strong>Runner</strong>.</p>
                </div>

                <div class="password-row">
                    <div>
                        <label>Password</label>
                        <div class="input-box">
                            <span>🔒</span>
                            <input type="password" name="password" id="password" placeholder="••••••••">
                        </div>
                    </div>

                    <div>
                        <label>Confirm</label>
                        <div class="input-box">
                            <span>🔒</span>
                            <input type="password" name="confirm_password" id="confirm_password" placeholder="••••••••">
                        </div>
                    </div>
                </div>

                <button type="submit" class="register-btn">
                    Register Account →
                </button>
            </form>

            <p class="login-text">
                Already have an account?
                <a href="login.php">Login here</a>
            </p>
        </div>
    </section>

    <footer>
        <div>
            <p>© 2026 FastDelivery. All rights reserved.</p>
        </div>

        <div class="footer-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
            <a href="#">Support</a>
            <a href="#">Contact</a>
        </div>
    </footer>

</body>

</html>