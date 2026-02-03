<html><head>
    <title>Douglas Millionnaire Love Connection</title>
    <link rel="stylesheet" href="style.css">
    </head><body>
    <header><h2>Douglas Millionnaire Love Connection</h2></header>
    <div class="container">
    <?php require 'config.php'; 
if(!isset($_SESSION['uid'])) die('Login required');
$u=$pdo->query("SELECT * FROM users WHERE id=".$_SESSION['uid'])->fetch();
if(!$u['verified']){ echo "Waiting for admin verification."; exit; }
$q=$pdo->prepare("SELECT * FROM users WHERE gender=? AND age BETWEEN ? AND ? AND country=? LIMIT 5");
$q->execute([$u['preference_gender'],$u['pref_age_min'],$u['pref_age_max'],$u['pref_country']]);
foreach($q as $m){ echo "<p>".$m['name']." - ".$m['country']."</p>"; }
?>
    </div>
    <footer>© 2026 douglas.co.ke</footer>
    </body></html>