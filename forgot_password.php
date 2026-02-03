<?php
require 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];

    // Check if user exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Generate a secure token
        $token = bin2hex(random_bytes(16));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Store token in DB
        $stmt = $pdo->prepare("UPDATE users SET reset_token=?, reset_expiry=? WHERE id=?");
        $stmt->execute([$token, $expiry, $user['id']]);

        // Create reset link
        $resetLink = "http://localhost/reset_password.php?token=$token";

        // TODO: Send email here. For now, display link
        $message = "Password reset link (for testing): <a href='$resetLink'>$resetLink</a>";
    } else {
        $message = "Email not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password | Douglas Millionnaire</title>
<style>
body { font-family: Arial,sans-serif; background:#f0f2f5; display:flex; justify-content:center; align-items:center; height:100vh; }
form { background:#fff; padding:30px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); width:300px; text-align:center; }
input { width:100%; padding:10px; margin:10px 0; border-radius:4px; border:1px solid #ccc; }
button { width:100%; padding:10px; border:none; border-radius:4px; background:#007bff; color:#fff; cursor:pointer; }
button:hover { background:#0056b3; }
.message { margin-top:15px; font-size:14px; color:#333; }
a { color:#007bff; text-decoration:none; }
</style>
</head>
<body>

<form method="post">
<h2>Forgot Password</h2>
<input type="email" name="email" placeholder="Enter your registered email" required>
<button>Send Reset Link</button>
<div class="message"><?= $message ?></div>
</form>

</body>
</html>
