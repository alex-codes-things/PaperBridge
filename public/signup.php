<?php

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/auth.css">
    <title>PaperBridge | Sign-Up</title>
</head>

<body>
    <h1 id="title">PaperBridge</h1>
    <div id="center-card">
        <h2 id="subtitle">Sign-Up</h2>
        <p id="info">Create your account and start turning confusing documents into clear next steps.</p>
        <form action="" method="post">
            <label for="fname" id="fname-label">First Name:</label>
            <div id="fname-box">
                <img src="images/sign-up/fname.png" alt="First name icon" id="fname-img">
                <input type="text" name="fname" id="fname-input" placeholder="Enter your first name">
            </div>
            <label for="email" id="email-label">Email:</label>
            <div id="email-box">
                <img src="images/sign-up/email.png" alt="Email address icon" id="email-img">
                <input type="email" id="email-input" placeholder="Enter your email address">
            </div>
            <label for="password" id="password-label">Password:</label>
            <div id="password-box">
                <img src="images/sign-up/password.png" alt="Password lock icon" id="password-img">
                <input type="password" id="password-input" placeholder="Create a strong password">
                <button type="button" id="password-value-btn">
                    <img src="images/sign-up/hidden.png" alt="Show or hide password icon" id="password-value-img">
                </button>
            </div>
            <label for="re-password" id="re-password-label">Confirm Password:</label>
            <div id="re-password-box">
                <img src="images/sign-up/password.png" alt="Confirm password lock icon" id="re-password-img">
                <input type="password" name="re-password" id="re-password-input" placeholder="Confirm your password">
                <button type="button" id="re-password-value-btn">
                    <img src="images/sign-up/hidden.png" alt="Show or hide confirm password icon" id="re-password-value-img">
                </button>
            </div>
            <button type="submit" id="submit-btn">Create Account</button>
        </form>
        <p id="redirect">Already have an account? <a href="login.php">Login</a></p>
    </div>
</body>

</html>