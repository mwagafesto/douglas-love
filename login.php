<?php
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare("SELECT * FROM users WHERE phone = ?");
    $stmt->execute([trim($_POST['phone'])]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($_POST['password'], $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = 'user'; // force role safely

        header("Location: user_dashboard.php");
        exit;

    } else {
        $error = "❌ Invalid phone number or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Douglas Millionnaire Love Connection</title>

<style>
body {
    font-family: Arial, sans-serif;
    background:#f4f4f9;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}
.container {
    background:#fff;
    padding:25px;
    border-radius:8px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    width:330px;
    text-align:center;
}
input {
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:5px;
    border:1px solid #ccc;
}
button {
    width:100%;
    padding:10px;
    border:none;
    border-radius:5px;
    background:#007bff;
    color:#fff;
    font-weight:bold;
    cursor:pointer;
}
button:hover { background:#0056b3; }

.error {
    color:#dc3545;
    font-weight:bold;
    margin-bottom:10px;
}

a {
    display:block;
    margin-top:10px;
    font-size:14px;
    text-decoration:none;
    color:#007bff;
}
a:hover { text-decoration:underline; }

.home-btn {
    background:#6c757d;
    color:#fff;
    padding:8px;
    border-radius:5px;
    margin-bottom:10px;
    display:inline-block;
}
.home-btn:hover { background:#5a6268; }
</style>
</head>

<body>

<div class="container">

<a href="index.php" class="home-btn">Home</a>

<h2>Douglas Millionnaire</h2>

<?php if (!empty($error)): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post">
    <input name="phone" placeholder="WhatsApp number (+254...)" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form>

<a href="forgot_password.php">Forgot Password?</a>

<p style="font-size:13px;margin-top:15px;">© 2026 douglas.co.ke</p>

</div>
</body>
</html>
