<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $errors = [];

    if (empty($_POST['email'])) $errors[] = "Email is required.";
    if (empty($_POST['mpesa_name'])) $errors[] = "M-Pesa name is required.";
    if (empty($_POST['mpesa_number'])) $errors[] = "M-Pesa number is required.";

    $photos_uploaded = true;
    for ($i = 0; $i < 3; $i++) {
        if (empty($_FILES['photo']['name'][$i])) {
            $photos_uploaded = false;
            break;
        }
    }
    if (!$photos_uploaded) $errors[] = "All 3 photos must be uploaded.";

    if (empty($errors)) {

        $photos = [];
        for ($i = 0; $i < 3; $i++) {
            $photos[] = file_get_contents($_FILES['photo']['tmp_name'][$i]);
        }

        $stmt = $pdo->prepare("
            INSERT INTO users
            (name, email, age, country, profession, gender, preference_gender,
             pref_age_min, pref_age_max, pref_country, phone,
             hiv_status, mpesa_name, mpesa_number, password,
             photo1, photo2, photo3, verified, status)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,0,'pending')
        ");

        $stmt->execute([
            $_POST['name'], $_POST['email'], $_POST['age'], $_POST['country'],
            $_POST['profession'], $_POST['gender'], $_POST['preference_gender'],
            $_POST['amin'], $_POST['amax'], $_POST['pcountry'], $_POST['phone'],
            $_POST['hiv'], $_POST['mpesa_name'], $_POST['mpesa_number'],
            password_hash($_POST['password'], PASSWORD_DEFAULT),
            $photos[0], $photos[1], $photos[2]
        ]);

        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['name'] = $_POST['name'];
        $_SESSION['role'] = 'user';

        header("Location: user_dashboard.php");
        exit;

    } else {
        echo "<div class='match'><strong>Error:</strong><br>" . implode("<br>", $errors) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Douglas Millionnaire Love Connection | Register</title>

<style>
body { font-family: Arial, sans-serif; background:#f4f4f9; margin:0; }
header, footer { background:#007bff; color:#fff; text-align:center; padding:15px; }
.container { max-width:600px; margin:30px auto; background:#fff; padding:25px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
h2,h3 { text-align:center; color:#333; }
label { display:block; margin-top:15px; font-weight:bold; }
input, select { width:100%; padding:10px; margin-top:5px; border-radius:5px; border:1px solid #ccc; }
button { width:100%; padding:12px; margin-top:20px; border:none; border-radius:5px; background:#28a745; color:#fff; font-weight:bold; cursor:pointer; }
button:hover { background:#218838; }
.match { background:#f8d7da; color:#842029; padding:10px; border-radius:5px; margin-bottom:15px; }
.note { font-size:14px; margin-top:10px; }
a.whatsapp { display:block; margin-top:15px; text-align:center; color:#25D366; font-weight:bold; text-decoration:none; }

.back-btn {
    display:inline-block;
    margin-bottom:15px;
    padding:10px 15px;
    background:#6c757d;
    color:#fff;
    text-decoration:none;
    border-radius:5px;
    font-weight:bold;
}
.back-btn:hover { background:#5a6268; }
</style>
</head>

<body>

<header>
<h2>Douglas Millionnaire Love Connection</h2>
<p>Serious International Matchmaking Platform</p>
</header>

<div class="container">

<a href="index.php" class="back-btn">Back to Home</a>

<h3>Create Your Profile (3 Photos Required)</h3>

<form method="post" enctype="multipart/form-data">
<label>Full Name</label>
<input name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Age</label>
<input type="number" name="age" required>

<label>Country</label>
<input name="country" required>

<label>Profession</label>
<input name="profession" required>

<label>Your Gender</label>
<select name="gender" required>
<option value="">Select</option>
<option value="male">Male</option>
<option value="female">Female</option>
</select>

<label>Looking For</label>
<select name="preference_gender" required>
<option value="">Select</option>
<option value="male">Man</option>
<option value="female">Woman</option>
</select>

<label>Preferred Age Range</label>
<input type="number" name="amin" placeholder="Min age">
<input type="number" name="amax" placeholder="Max age">

<label>Preferred Country</label>
<input name="pcountry">

<label>WhatsApp Number</label>
<input name="phone" required>

<label>HIV Status</label>
<input name="hiv">

<label>M-Pesa Number</label>
<input name="mpesa_number" required>

<label>M-Pesa Name</label>
<input name="mpesa_name" required>

<label>Upload 3 Photos</label>
<input type="file" name="photo[]" required>
<input type="file" name="photo[]" required>
<input type="file" name="photo[]" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit">Submit & Wait for Verification</button>
</form>

<p class="note"><strong>NOTE:</strong> Registration fee is <strong>350 KES</strong>.</p>
<a class="whatsapp" href="https://wa.me/254722549683">Chat Admin</a>

</div>

<footer>&copy; 2026 douglas.co.ke</footer>
</body>
</html>
