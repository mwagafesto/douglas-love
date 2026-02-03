<?php
require 'config.php'; // session already started

// Only allow admin
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    die("Access denied. Admins only.");
}

/* VERIFY USER */
if(isset($_GET['verify'])){
    $id=(int)$_GET['verify'];
    $pdo->query("UPDATE users SET verified=1 WHERE id=$id");

    // WhatsApp auto message
    $user=$pdo->query("SELECT phone,name FROM users WHERE id=$id")->fetch();
    $msg="Hello ".$user['name'].", your Douglas Love Connection account has been VERIFIED. Welcome! Payment of KES 350 received.";
    $link="https://wa.me/".$user['phone']."?text=".urlencode($msg);
    header("Location: $link");
    exit;
}

/* SUSPEND / BLOCK / UNBLOCK */
if(isset($_GET['action'])){
    $id=(int)$_GET['id'];
    $action=$_GET['action'];
    if(in_array($action,['suspended','blocked','active'])){
        $pdo->query("UPDATE users SET status='$action' WHERE id=$id");
    }
}

/* DELETE USER */
if(isset($_GET['delete'])){
    $pdo->query("DELETE FROM users WHERE id=".(int)$_GET['delete']);
}

/* VIEW USER PROFILE */
$viewUser = null;
if(isset($_GET['view'])){
    $id=(int)$_GET['view'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
    $stmt->execute([$id]);
    $viewUser=$stmt->fetch(PDO::FETCH_ASSOC);
    if(!$viewUser) die("User not found.");
}

/* STATS */
$totalVerified=$pdo->query("SELECT COUNT(*) FROM users WHERE verified=1 AND role!='admin'")->fetchColumn();
$totalEarnings=$totalVerified * 350;
$regions=$pdo->query("SELECT country,COUNT(*) total FROM users GROUP BY country")->fetchAll();
$pending=$pdo->query("SELECT * FROM users WHERE verified=0")->fetchAll();
$allUsers=$pdo->query("SELECT * FROM users")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Douglas Millionnaire</title>
<style>
/* ===== GLOBAL ===== */
html, body {
    height: 100%;
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f9f9f9;
    display: flex;
    flex-direction: column;
}

/* ===== TOP BAR ===== */
.top-bar {
    position: fixed;
    top: 0;
    right: 0;
    left: 0;
    height: 60px;
    background: #007bff;
    color: #fff;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    padding: 0 30px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    z-index: 1000;
    gap: 15px;
}

.top-bar .welcome {
    font-size: 16px;
    font-weight: bold;
}

.logout-btn {
    padding: 8px 20px;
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

/* ===== MAIN CONTENT ===== */
.container {
    max-width: 1200px;
    width: 95%;
    margin: 80px auto 0; /* leave space for fixed top bar */
    flex: 1;
    display: flex;
    flex-direction: column;
}

/* ===== SECTIONS ===== */
.section {
    background: #fff;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

h2,h3 { color:#333; margin:10px 0; }

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}
th, td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: left;
}
th {
    background: #007bff;
    color: #fff;
}

/* ===== USER PHOTOS ===== */
img.user-photo {
    max-width: 80px;
    border-radius: 5px;
    margin-right: 5px;
}

/* ===== ACTION BUTTONS ===== */
a.button {
    padding: 5px 10px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
    margin: 2px;
    display: inline-block;
    font-size: 13px;
}
a.verify { background:#28a745; color:#fff; }
a.block { background:#dc3545; color:#fff; }
a.unblock { background:#ffc107; color:#000; }
a.suspend { background:#6c757d; color:#fff; }
a.delete { background:#343a40; color:#fff; }
a.whatsapp { background:#25D366; color:#fff; }
a.view { background:#17a2b8; color:#fff; }
a.back { background:#6c757d; color:#fff; }

/* ===== FOOTER ===== */
footer {
    background: #007bff;
    color: #fff;
    text-align: center;
    padding: 15px;
    margin-top: auto;
}

/* ===== RESPONSIVE TABLE ===== */
@media(max-width:768px){
    table, thead, tbody, th, td, tr { display:block; width: 100%; }
    th { position:absolute; left:-9999px; top:-9999px; }
    td { border:none; position:relative; padding-left:50%; margin-bottom:10px; }
    td:before { position:absolute; left:10px; top:10px; font-weight:bold; content:attr(data-label); }
}
</style>
</head>
<body>

<!-- ===== TOP BAR ===== -->
<div class="top-bar">
    <div class="welcome">Welcome Admin, <?= htmlspecialchars($_SESSION['name']) ?></div>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="container">

<?php if($viewUser): ?>
<div class="section">
<h3>User Profile</h3>
<b>Name:</b> <?= htmlspecialchars($viewUser['name']) ?><br>
<b>Email:</b> <?= htmlspecialchars($viewUser['email']) ?><br>
<b>Age:</b> <?= htmlspecialchars($viewUser['age']) ?><br>
<b>Country:</b> <?= htmlspecialchars($viewUser['country']) ?><br>
<b>Profession:</b> <?= htmlspecialchars($viewUser['profession']) ?><br>
<b>Gender:</b> <?= htmlspecialchars($viewUser['gender']) ?><br>
<b>Preference Gender:</b> <?= htmlspecialchars($viewUser['preference_gender']) ?><br>
<b>Preferred Age Range:</b> <?= htmlspecialchars($viewUser['pref_age_min'] ?? '') ?> - <?= htmlspecialchars($viewUser['pref_age_max'] ?? '') ?><br>
<b>Preferred Country:</b> <?= htmlspecialchars($viewUser['pref_country'] ?? '') ?><br>
<b>Mpesa Name:</b> <?= htmlspecialchars($viewUser['mpesa_name'] ?? '') ?><br>
<b>Mpesa Number:</b> <?= htmlspecialchars($viewUser['mpesa_number'] ?? '') ?><br>
<b>HIV Status:</b> <?= htmlspecialchars($viewUser['hiv_status'] ?? '') ?><br>

<?php
// Display images from database (stored as BLOBs)
for($i=1;$i<=3;$i++):
    if(!empty($viewUser["photo$i"])):
?>
<img class="user-photo" src="data:image/jpeg;base64,<?= base64_encode($viewUser["photo$i"]) ?>" alt="Photo <?= $i ?>">
<?php
    endif;
endfor;
?>
<br><a class="button back" href="admin.php">Back to Dashboard</a>
</div>
<?php endif; ?>

<div class="section">
<h3>Pending Verification</h3>
<?php foreach($pending as $u): ?>
<div style="margin-bottom:10px; padding:10px; border-radius:5px; background:#fefefe; box-shadow:0 1px 2px rgba(0,0,0,0.1);">
<b><?= htmlspecialchars($u['name']) ?></b><br>
<?php for($i=1;$i<=3;$i++):
    if(!empty($u["photo$i"])): ?>
        <img class="user-photo" src="data:image/jpeg;base64,<?= base64_encode($u["photo$i"]) ?>" alt="Photo <?= $i ?>">
<?php endif; endfor; ?><br>
Mpesa: <?= htmlspecialchars($u['mpesa_name'] ?? '') ?> (<?= htmlspecialchars($u['mpesa_number'] ?? '') ?>)<br>
IP: <?= htmlspecialchars($u['ip_address'] ?? '') ?><br>
<a class="button verify" href="?verify=<?= $u['id'] ?>">Verify & Notify</a>
<a class="button view" href="?view=<?= $u['id'] ?>">View Profile</a>
</div>
<?php endforeach; ?>
</div>

<div class="section">
<h3>All Users Control</h3>
<table>
<thead>
<tr>
<th>Name</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach($allUsers as $u): ?>
<tr>
<td data-label="Name"><?= htmlspecialchars($u['name']) ?></td>
<td data-label="Status"><?= htmlspecialchars($u['status']) ?> <?= $u['verified']?'(Verified)':'' ?></td>
<td data-label="Actions">
<?php if($u['status']!='suspended'): ?><a class="button suspend" href="?action=suspended&id=<?= $u['id'] ?>">Suspend</a><?php endif; ?>
<?php if($u['status']!='blocked'): ?><a class="button block" href="?action=blocked&id=<?= $u['id'] ?>">Block</a><?php else: ?><a class="button unblock" href="?action=active&id=<?= $u['id'] ?>">Unblock</a><?php endif; ?>
<a class="button delete" href="?delete=<?= $u['id'] ?>" onclick="return confirm('Delete user?')">Delete</a>
<a class="button view" href="?view=<?= $u['id'] ?>">View Profile</a>
<?php if(!empty($u['phone'])): ?>
<a class="button whatsapp" href="https://wa.me/<?= preg_replace('/[^0-9]/','',$u['phone']) ?>" target="_blank">WhatsApp</a>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<footer>&copy; 2026 douglas.co.ke</footer>

</div>
</body>
</html>
