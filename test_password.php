<?php
$hash = '$2y$10$W2jldKGWdpqPzaOKPT7RKuQmE/KL5gfZzw9Qyl8QplIeir2f4ooC.';
$password = 'password';

if(password_verify($password, $hash)){
    echo "Password matches!";
}else{
    echo "No match";
}
?>
