<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM admin_users WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['admin'] = $user;
        header("Location: admin_dashboard.php");
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Emergency Hub</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-box { max-width: 400px; margin: 100px auto; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .login-box input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        .login-box label { display: block; margin-top: 10px; font-weight: 500; font-size: 14px; color: #555; }
    </style>
</head>
<body style="background: #e9ecef;">
    <a href="#main-content" class="skip-link">Skip to main content</a>
    <main id="main-content">
        <div class="login-box">
            <h2 style="text-align: center; color: #d32f2f;">Admin Access</h2>
            <?php if(isset($error)) echo "<p style='color:red;' role='alert'>$error</p>"; ?>
            <form method="POST">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Username" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Password" required>

                <button type="submit" name="login" class="call-btn" style="width: 100%; border:none; cursor:pointer; margin-top: 20px;">Sign In</button>
            </form>
        </div>
    </main>
</body>
</html>