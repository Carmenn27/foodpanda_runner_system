<?php
session_start();
include 'db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Invalid password. Please try again.";
        }
    } else {
        $message = "Email not found. Please register first.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | FastDelivery </title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body class="login-page">

<header class="top-header">
    <div class="brand">FastDelivery </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="login.php" class="active">Login</a>
        <a href="register.php">Register</a>
        <a href="dashboard.php">Dashboard</a>
    </nav>
</header>

<section class="login-section">
    <div class="login-container">

        <div class="login-info">
            <h1>Empowering the Fleet of Tomorrow.</h1>

            <div class="info-item">
                <div class="info-icon">📦</div>
                <div>
                    <h3>Fast Order Assignment</h3>
                    <p>Optimized routing helps assign delivery orders quickly and efficiently.</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">📍</div>
                <div>
                    <h3>Runner Tracking</h3>
                    <p>Real-time delivery visibility for smooth restaurant and runner coordination.</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">🔔</div>
                <div>
                    <h3>Delivery Updates</h3>
                    <p>Stay informed with status updates for every delivery milestone.</p>
                </div>
            </div>

            <p class="illustration-text">Illustrated by FastDelivery </p>
        </div>

        <div class="login-form-area">
            <h2>Welcome Back</h2>
            <p class="login-desc">Login to manage your delivery schedule and orders.</p>

            <?php if ($message != "") { ?>
                <p class="error-message"><?php echo $message; ?></p>
            <?php } ?>

            <form method="POST" action="" onsubmit="return validateLoginForm()">
                <label>Email Address</label>
                <div class="input-box">
                    <span>✉️</span>
                    <input type="email" name="email" id="login_email" placeholder="runner@fastdelivery.com">
                </div>

                <div class="password-label-row">
                    <label>Password</label>
                    <a href="#">Forgot password?</a>
                </div>

                <div class="input-box">
                    <span>🔒</span>
                    <input type="password" name="password" id="login_password" placeholder="••••••••">
                </div>

                <button type="submit" class="login-btn">Login →</button>
            </form>

            <p class="register-text">
                Don’t have an account?
                <a href="register.php">Register Now</a>
            </p>

            </div>
        </div>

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