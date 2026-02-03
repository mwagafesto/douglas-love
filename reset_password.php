<?php
require 'config.php';
$message = '';

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Check if token exists and not expired
    $stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token=? AND reset_expiry >= NOW()");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if (!$user) {
        die("Invalid or expired token.");
    }

    // Handle password reset
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password = $_POST['password'];
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE users SET password=?, reset_token=NULL, reset_expiry=NULL WHERE id=?");
        $stmt->execute([$hashed, $user['id']]);

        $message = "Password successfully reset. <a href='login.php'>Login</a>";
    }

} else {
    die("No token provided.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password | Douglas Millionnaire</title>
<style>
body { font-family: Arial,sans-serif; background:#f0f2f5; display:flex; justify-content:center; align-items:center; height:100vh; }
form { background:#fff; padding:30px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); width:300px; text-align:center; }
input { width:100%; padding:10px; margin:10px 0; border-radius:4px; border:1px solid #ccc; }
button { width:100%; padding:10px; border:none; border-radius:4px; background:#28a745; color:#fff; cursor:pointer; }
button:hover { background:#218838; }
.message { margin-top:15px; font-size:14px; color:#333; }
</style>
</head>
<body>

<form method="post">
<h2>Reset Password</h2>
<input type="password" name="password" placeholder="New Password" required>
<button>Reset Password</button>
<div class="message"><?= $message ?></div>
</form>

</body>
</html>
