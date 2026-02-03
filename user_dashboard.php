<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

/* ===== FETCH USER ===== */
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

/* ===== UPDATE PROFILE ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("
        UPDATE users SET
        name=?, age=?, country=?, profession=?, gender=?, preference_gender=?,
        pref_age_min=?, pref_age_max=?, pref_country=?, hiv_status=?
        WHERE id=?
    ");
    $stmt->execute([
        $_POST['name'], $_POST['age'], $_POST['country'], $_POST['profession'],
        $_POST['gender'], $_POST['preference_gender'], $_POST['amin'],
        $_POST['amax'], $_POST['pcountry'], $_POST['hiv'], $user['id']
    ]);
    $msg = "Profile updated successfully";

    $stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
    $stmt->execute([$user['id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}

/* ===== FETCH 5 MATCHES ===== */
$matches = [];
if ($user['verified']) {
    $m = $pdo->prepare("
        SELECT id, name, age, country, profession, photo1
        FROM users
        WHERE id != ?
        AND gender = ?
        AND age BETWEEN ? AND ?
        AND verified = 1
        AND status = 'active'
        LIMIT 5
    ");
    $m->execute([
        $user['id'], $user['preference_gender'], $user['pref_age_min'] ?: 18, $user['pref_age_max'] ?: 99
    ]);
    $matches = $m->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<style>
/* ===== GLOBAL ===== */
html, body {
    height: 100%;
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f4f9;
    display: flex;
    flex-direction: column;
}

/* ===== TOP BAR ===== */
.top-bar {
    position: fixed;
    top: 0;
    right: 0;
    left: 0;
    background: #fff;
    padding: 15px 30px;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    z-index: 1000;
}

.welcome {
    font-size: 14px;
    color: #333;
}

/* ===== LOGOUT BUTTON ===== */
.logout-btn {
    padding: 9px 22px;
    background: linear-gradient(135deg,#ff4d4d,#c82333);
    color: #fff;
    text-decoration: none;
    border-radius: 30px;
    font-weight: bold;
    transition: 0.3s;
}
.logout-btn:hover {
    background: linear-gradient(135deg,#c82333,#a71d2a);
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    transform: translateY(-1px);
}

/* ===== CONTAINER ===== */
.container {
    max-width: 1000px;
    margin: 100px auto 0; /* push down for top-bar */
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    flex: 1; /* fill remaining height */
    display: flex;
    flex-direction: column;
}

/* ===== STATUS BOX ===== */
.status-box {
    background: #eef3ff;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}
.status-box span { font-weight: bold; }

/* ===== MATCHES GRID ===== */
.matches {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px,1fr));
    gap: 15px;
}

.match-card {
    background: #f8f9fa;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
}

.match-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 6px;
}

/* ===== PROFILE TOGGLE ===== */
.toggle-btn {
    background: #6c757d;
    color: #fff;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
    display: inline-block;
    margin: 20px 0;
}
.hidden { display: none; }

/* ===== FORM ===== */
input, select {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
button {
    margin-top: 15px;
    padding: 10px;
    background: #28a745;
    color: #fff;
    border: none;
    border-radius: 5px;
    font-weight: bold;
}

/* ===== USER PHOTOS ===== */
.user-photo {
    max-width: 120px;
    margin: 8px;
    border-radius: 6px;
}

/* ===== FOOTER ===== */
footer {
    background: #007bff;
    color: #fff;
    text-align: center;
    padding: 15px;
    margin-top: auto; /* push to bottom */
}
</style>

<script>
function toggleProfile() {
    document.getElementById("profileSection").classList.toggle("hidden");
}
</script>
</head>

<body>

<!-- ===== TOP BAR ===== -->
<div class="top-bar">
    <div class="welcome">
        Welcome, <b><?= htmlspecialchars($user['name']) ?></b>
        <div class="toggle-btn" onclick="toggleProfile()" style="margin-left:10px;">View Profile</div>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="container">

    <!-- STATUS -->
    <div class="status-box">
        <p>Status: <span><?= ($user['verified'] == 1) ? 'Approved' : (!empty($user['status']) ? htmlspecialchars($user['status']) : 'Pending') ?></span></p>
        <p>Verification: <span><?= ($user['verified'] == 1) ? 'Verified' : 'Pending' ?></span></p>
        <p>Payment: <span><?= !empty($user['mpesa_number']) ? 'Submitted (350 KES)' : 'Pending' ?></span></p>
    </div>

    <!-- MATCHES -->
    <h3>Your Matches</h3>

    <?php if (!$user['verified']): ?>
        <p><b>⏳ Matches will appear after admin verification.</b></p>
    <?php elseif (empty($matches)): ?>
        <p>No matches found yet.</p>
    <?php else: ?>
        <div class="matches">
            <?php foreach ($matches as $m): ?>
                <div class="match-card">
                    <?php if ($m['photo1']): ?>
                        <img src="data:image/jpeg;base64,<?= base64_encode($m['photo1']) ?>">
                    <?php endif; ?>
                    <b><?= htmlspecialchars($m['name']) ?></b><br>
                    <?= $m['age'] ?> yrs · <?= htmlspecialchars($m['country']) ?><br>
                    <?= htmlspecialchars($m['profession']) ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- HIDDEN PROFILE -->
    <div id="profileSection" class="hidden">
        <h3>Your Profile</h3>
        <?php if(isset($msg)) echo "<b style='color:green;'>$msg</b>"; ?>

        <form method="post">
            <input name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
            <input type="number" name="age" value="<?= $user['age'] ?>" required>
            <input name="country" value="<?= htmlspecialchars($user['country']) ?>" required>
            <input name="profession" value="<?= htmlspecialchars($user['profession']) ?>" required>

            <select name="gender">
                <option value="male" <?= $user['gender']=='male'?'selected':'' ?>>Male</option>
                <option value="female" <?= $user['gender']=='female'?'selected':'' ?>>Female</option>
            </select>

            <select name="preference_gender">
                <option value="male" <?= $user['preference_gender']=='male'?'selected':'' ?>>Man</option>
                <option value="female" <?= $user['preference_gender']=='female'?'selected':'' ?>>Woman</option>
            </select>

            <input name="amin" value="<?= $user['pref_age_min'] ?>" placeholder="Min age">
            <input name="amax" value="<?= $user['pref_age_max'] ?>" placeholder="Max age">
            <input name="pcountry" value="<?= htmlspecialchars($user['pref_country']) ?>">
            <input name="hiv" value="<?= htmlspecialchars($user['hiv_status']) ?>">

            <button>Update Profile</button>
        </form>

        <h3>Your Photos</h3>
        <?php for($i=1;$i<=3;$i++):
            if($user["photo$i"]): ?>
                <img class="user-photo" src="data:image/jpeg;base64,<?= base64_encode($user["photo$i"]) ?>">
        <?php endif; endfor; ?>

        <h3>Requirements</h3>
        <ul>
            <li>3 clear photos</li>
            <li>350 KES payment</li>
            <li>Admin verification</li>
        </ul>
    </div>

</div>

<footer>© 2026 douglas.co.ke</footer>

</body>
</html>
