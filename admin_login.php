<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture details
    $ip = $_SERVER['REMOTE_ADDR'];
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
    $time = date("Y-m-d H:i:s");

    // Format log
    $logData = "[$time] IP: $ip | Email: $email | Password: $password | Agent: $userAgent\n";

    // Save to file
    file_put_contents("honeypot_log.txt", $logData, FILE_APPEND);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
    body {
        font-family: Arial;
        background: #f5f5f5;
        padding: 60px;
    }

    .container {
        background: #fff;
        padding: 30px;
        max-width: 400px;
        margin: auto;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    input {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
    }

    .error {
        color: red;
        margin-top: 10px;
    }
    </style>
</head>

<body>
    <div class="container">
        <h2>Admin Login</h2>
        <form method="POST" action="admin_login.php">
            <input type="text" name="email" placeholder="Admin Email or Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input classs="btn" type="submit" value="Login">
        </form>

        <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <p class="error">Invalid credentials. Please try again.</p>
        <?php endif; ?>
    </div>
</body>

</html>