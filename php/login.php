<?php
header('Content-Type: application/json');
require 'db_mysql.php';
require 'redis.php';

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id,password FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($user_id, $hash);
if($stmt->fetch()){
    if(password_verify($password, $hash)){
        $redis->set("session:$user_id", time());
        $redis->expire("session:$user_id", 3600);
        echo json_encode(['status'=>'success','message'=>'Login successful','user_id'=>$user_id]);
    } else {
        echo json_encode(['status'=>'error','message'=>'Invalid password']);
    }
} else {
    echo json_encode(['status'=>'error','message'=>'Email not found']);
}
?>
