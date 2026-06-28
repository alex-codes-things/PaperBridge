<?php

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/auth.css">
    <title>PaperBridge | Login</title>
</head>

<body>
    <h1 id="title">PaperBridge</h1>
    <div id="center-card">
        <h2 id="subtitle">Login</h2>
        <p id="info">Log into your account to continue turning confusing documents into clear next steps.</p>
        <form action="" method="post">
            <label for="email" id="email-label">Email:</label>
            <div id="email-box">
                <img src="images/sign-up/email.png" alt="Email address icon" id="email-img">
                <input type="email" id="email-input" placeholder="Enter your email address">
            </div>
            <label for="password" id="password-label">Password:</label>
            <div id="password-box">
                <img src="images/sign-up/password.png" alt="Password lock icon" id="password-img">
                <input type="password" id="password-input" placeholder="Enter your password">
                <button type="button" id="password-value-btn">
                    <img src="images/sign-up/hidden.png" alt="Show or hide password icon" id="password-value-img">
                </button>
            </div>
            <button type="submit" id="submit-btn">Login</button>
        </form>
        <p id="redirect">Don't have an account? <a href="signup.php">SignUp</a></p>
    </div>
</body>

</html>