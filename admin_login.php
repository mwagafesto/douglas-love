<?php
require 'config.php';

// Initialize error message
$error = '';

// Handle POST login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Fetch admin by email
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
    $stmt->execute([$_POST['email']]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($_POST['password'], $admin['password'])) {
        // Set session variables
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['role'] = 'admin';
        $_SESSION['name'] = $admin['name'];

        // Redirect to admin dashboard
        header("Location: admin.php");
        exit;
    } else {
        $error = "Invalid admin credentials";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login | Douglas Millionnaire</title>
<style>
body { font-family: Arial, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
form { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 300px; }
input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 4px; border: 1px solid #ccc; }
button { width: 100%; padding: 10px; border: none; border-radius: 4px; background: #007bff; color: #fff; cursor: pointer; }
button:hover { background: #0056b3; }
.error { color: red; text-align: center; }
</style>
</head>
<body>

<form method="post">
<h2 style="text-align:center;">Admin Login</h2>

<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button>Login</button>

<?php if($error): ?>
<p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
</form>

</body>
</html>
