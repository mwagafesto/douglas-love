<?php
$password = 'password'; // the admin password you want
$hash = password_hash($password, PASSWORD_DEFAULT);
echo $hash;
?>
